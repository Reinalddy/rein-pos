<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class TransactionHistoryService
{
    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function listForBranch(?int $branchId, string $period = 'all'): Collection
    {
        return Transaction::query()
            ->when($branchId, fn (Builder $query) => $query->where('branch_id', $branchId))
            ->when($period === 'today', fn (Builder $query) => $query->whereDate('transacted_at', today()))
            ->when($period === 'week', fn (Builder $query) => $query->where('transacted_at', '>=', now()->subDays(7)))
            ->when($period === 'month', fn (Builder $query) => $query->whereMonth('transacted_at', now()->month)->whereYear('transacted_at', now()->year))
            ->with(['cashier:id,name', 'items'])
            ->latest('transacted_at')
            ->get()
            ->map(function (Transaction $trx) {
                $grossProfit = max(0, $trx->total_amount - $trx->tax_amount - $trx->total_cost);

                return [
                    'id' => (string) $trx->id,
                    'code' => $trx->invoice_number,
                    'dateTime' => $trx->transacted_at?->format('d/m/Y H:i') ?? '-',
                    'cashier' => $trx->cashier?->name ?? 'Kasir',
                    'totalItems' => (int) $trx->items->sum('quantity'),
                    'subtotal' => $trx->subtotal,
                    'taxAmount' => $trx->tax_amount,
                    'totalPayment' => $trx->total_amount,
                    'paidAmount' => $trx->paid_amount,
                    'grossProfit' => $grossProfit,
                    'paymentMethod' => $this->formatPaymentMethod($trx->payment_method),
                    'status' => $trx->status === 'paid' ? 'Lunas' : 'Batal',
                    'items' => $trx->items->map(fn (TransactionItem $item) => [
                        'name' => $item->product_name,
                        'qty' => $item->quantity,
                        'price' => $item->sell_price,
                    ])->values()->all(),
                ];
            });
    }

    private function formatPaymentMethod(string $method): string
    {
        return match (strtolower($method)) {
            'qris' => 'QRIS',
            'debit' => 'Debit',
            default => 'Tunai',
        };
    }
}
