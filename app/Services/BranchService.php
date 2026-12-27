<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\BranchProduct;
use App\Models\Product;
use App\Models\StoreSetting;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class BranchService
{
    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function listAll(): Collection
    {
        return Branch::query()
            ->withCount(['users', 'transactions'])
            ->orderBy('id')
            ->get()
            ->map(fn (Branch $branch) => [
                'id' => $branch->id,
                'code' => $branch->code,
                'name' => $branch->name,
                'address' => $branch->address ?? '',
                'phone' => $branch->phone ?? '',
                'whatsapp' => $branch->whatsapp ?? '',
                'isActive' => (bool) $branch->is_active,
                'status' => $branch->is_active ? 'Aktif' : 'Nonaktif',
                'usersCount' => $branch->users_count,
                'transactionsCount' => $branch->transactions_count,
            ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Branch
    {
        $branch = Branch::create([
            'code' => strtoupper($data['code']),
            'name' => $data['name'],
            'address' => $data['address'] ?: null,
            'phone' => $data['phone'] ?: null,
            'whatsapp' => $data['whatsapp'] ?: null,
            'is_active' => (bool) $data['isActive'],
        ]);

        StoreSetting::create([
            'branch_id' => $branch->id,
            'store_name' => $branch->name,
            'address' => $branch->address,
            'phone' => $branch->phone,
            'whatsapp' => $branch->whatsapp,
            'tax_enabled' => true,
            'tax_rate' => 11.00,
            'max_discount_percent' => 50,
            'price_rounding' => 'none',
            'invoice_format' => 'TRX-YYYY-',
            'sequence_reset' => 'monthly',
            'paper_size' => '88mm',
            'printer_margin_mm' => 5,
            'auto_print' => true,
        ]);

        $now = now();
        $rows = Product::query()
            ->pluck('id')
            ->map(fn (int $productId) => [
                'branch_id' => $branch->id,
                'product_id' => $productId,
                'stock' => 0,
                'min_stock' => 20,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ])
            ->all();

        if ($rows !== []) {
            BranchProduct::insert($rows);
        }

        return $branch;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Branch $branch, array $data): Branch
    {
        $branch->update([
            'code' => strtoupper($data['code']),
            'name' => $data['name'],
            'address' => $data['address'] ?: null,
            'phone' => $data['phone'] ?: null,
            'whatsapp' => $data['whatsapp'] ?: null,
            'is_active' => (bool) $data['isActive'],
        ]);

        return $branch;
    }

    public function delete(Branch $branch): void
    {
        if (Branch::query()->count() <= 1) {
            throw ValidationException::withMessages([
                'branch' => 'Minimal harus ada 1 cabang aktif di sistem.',
            ]);
        }

        if ($branch->transactions()->exists()) {
            throw ValidationException::withMessages([
                'branch' => 'Cabang ini memiliki riwayat transaksi dan tidak dapat dihapus. Nonaktifkan saja statusnya.',
            ]);
        }

        $branch->delete();
    }
}
