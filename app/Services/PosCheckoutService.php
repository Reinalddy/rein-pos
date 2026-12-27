<?php

namespace App\Services;

use App\Models\BranchProduct;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Carbon\CarbonInterface;
use Illuminate\Validation\ValidationException;

class PosCheckoutService
{
    /**
     * @param  array<string, mixed>  $data
     *
     * @throws ValidationException
     */
    public function process(array $data, int $branchId, ?int $userId): Transaction
    {
        $now = now();

        $prepared = $this->prepareItemsAndDeductStock(
            items: $data['items'],
            branchId: $branchId,
            userId: $userId,
            now: $now,
        );

        $totals = $this->calculateTotals(
            subtotal: $prepared['subtotal'],
            discountType: $data['discount_type'],
            discountValue: (int) $data['discount_value'],
            taxEnabled: (bool) $data['tax_enabled'],
            paidAmount: (int) $data['paid_amount'],
        );

        $invoiceNumber = $this->generateInvoiceNumber($now);

        $transaction = Transaction::create([
            'branch_id' => $branchId,
            'invoice_number' => $invoiceNumber,
            'user_id' => $userId,
            'subtotal' => $prepared['subtotal'],
            'discount_type' => $data['discount_type'],
            'discount_value' => (int) $data['discount_value'],
            'discount_amount' => $totals['discount_amount'],
            'tax_enabled' => (bool) $data['tax_enabled'],
            'tax_amount' => $totals['tax_amount'],
            'total_amount' => $totals['total_amount'],
            'paid_amount' => $totals['paid_amount'],
            'change_amount' => $totals['change_amount'],
            'total_cost' => $prepared['total_cost'],
            'payment_method' => $data['payment_method'],
            'status' => 'paid',
            'transacted_at' => $now,
        ]);

        $this->persistChildRecords(
            transactionId: $transaction->id,
            itemRows: $prepared['item_rows'],
            movementRows: $prepared['movement_rows'],
        );

        return $transaction;
    }

    /**
     * @param  array<int, array{product_id: int, quantity: int}>  $items
     * @return array{subtotal: int, total_cost: int, item_rows: array<int, array<string, mixed>>, movement_rows: array<int, array<string, mixed>>}
     *
     * @throws ValidationException
     */
    private function prepareItemsAndDeductStock(
        array $items,
        int $branchId,
        ?int $userId,
        CarbonInterface $now,
    ): array {
        $productIds = collect($items)->pluck('product_id')->unique()->all();

        $products = Product::query()
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        $branchProducts = BranchProduct::query()
            ->where('branch_id', $branchId)
            ->whereIn('product_id', $productIds)
            ->lockForUpdate()
            ->get()
            ->keyBy('product_id');

        $subtotal = 0;
        $totalCost = 0;
        $itemRows = [];
        $movementRows = [];

        foreach ($items as $entry) {
            $product = $products->get($entry['product_id']);
            $branchProduct = $branchProducts->get($entry['product_id']);
            $qty = (int) $entry['quantity'];

            if (! $product || ! $branchProduct) {
                throw ValidationException::withMessages([
                    'items' => 'Salah satu produk tidak tersedia di cabang ini.',
                ]);
            }

            if ($branchProduct->stock < $qty) {
                throw ValidationException::withMessages([
                    'items' => "Stok {$product->name} tidak mencukupi (tersisa {$branchProduct->stock}).",
                ]);
            }

            $unitPrice = $branchProduct->sell_price_override ?? $product->sell_price;
            $lineSubtotal = $unitPrice * $qty;
            $subtotal += $lineSubtotal;
            $totalCost += $product->buy_price * $qty;

            $stockBefore = $branchProduct->stock;
            $stockAfter = $stockBefore - $qty;
            $branchProduct->update(['stock' => $stockAfter]);

            $itemRows[] = [
                'product_id' => $product->id,
                'product_code' => $product->code,
                'product_name' => $product->name,
                'buy_price' => $product->buy_price,
                'sell_price' => $unitPrice,
                'quantity' => $qty,
                'subtotal' => $lineSubtotal,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            $movementRows[] = [
                'branch_id' => $branchId,
                'product_id' => $product->id,
                'user_id' => $userId,
                'type' => 'out',
                'quantity' => -$qty,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'reference_type' => 'transaction',
                'notes' => 'Penjualan kasir',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        return [
            'subtotal' => $subtotal,
            'total_cost' => $totalCost,
            'item_rows' => $itemRows,
            'movement_rows' => $movementRows,
        ];
    }

    /**
     * @return array{discount_amount: int, tax_amount: int, total_amount: int, paid_amount: int, change_amount: int}
     *
     * @throws ValidationException
     */
    private function calculateTotals(
        int $subtotal,
        string $discountType,
        int $discountValue,
        bool $taxEnabled,
        int $paidAmount,
    ): array {
        $discountAmount = $discountType === 'percent'
            ? (int) round(min($subtotal, ($subtotal * $discountValue) / 100))
            : (int) min($subtotal, $discountValue);

        $taxable = max(0, $subtotal - $discountAmount);
        $taxAmount = $taxEnabled ? (int) round($taxable * 0.11) : 0;
        $totalAmount = $taxable + $taxAmount;

        if ($paidAmount < $totalAmount) {
            throw ValidationException::withMessages([
                'paid_amount' => 'Jumlah bayar kurang dari total pembayaran.',
            ]);
        }

        return [
            'discount_amount' => $discountAmount,
            'tax_amount' => $taxAmount,
            'total_amount' => $totalAmount,
            'paid_amount' => $paidAmount,
            'change_amount' => $paidAmount - $totalAmount,
        ];
    }

    private function generateInvoiceNumber(CarbonInterface $now): string
    {
        $nextSeq = Transaction::query()->count() + 1;

        return sprintf('TRX-%s-%04d', $now->format('Ymd'), $nextSeq);
    }

    /**
     * @param  array<int, array<string, mixed>>  $itemRows
     * @param  array<int, array<string, mixed>>  $movementRows
     */
    private function persistChildRecords(
        int $transactionId,
        array $itemRows,
        array $movementRows,
    ): void {
        $items = array_map(
            fn (array $row) => [...$row, 'transaction_id' => $transactionId],
            $itemRows,
        );

        $movements = array_map(
            fn (array $row) => [...$row, 'reference_id' => $transactionId],
            $movementRows,
        );

        TransactionItem::insert($items);
        StockMovement::insert($movements);
    }
}
