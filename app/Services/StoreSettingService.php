<?php

namespace App\Services;

use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Support\Collection;

class StoreSettingService
{
    public function getOrCreateForBranch(?int $branchId): StoreSetting
    {
        return StoreSetting::firstOrCreate(
            ['branch_id' => $branchId],
            [
                'store_name' => 'Toko Sumber Rezeki',
                'tax_enabled' => true,
                'tax_rate' => 11.00,
                'max_discount_percent' => 50,
                'price_rounding' => 'none',
                'invoice_format' => 'TRX-YYYY-',
                'sequence_reset' => 'monthly',
                'paper_size' => '88mm',
                'printer_margin_mm' => 5,
                'auto_print' => true,
            ]
        );
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function updateForBranch(?int $branchId, array $attributes): StoreSetting
    {
        $setting = $this->getOrCreateForBranch($branchId);
        $setting->update($attributes);

        return $setting;
    }

    /**
     * @return Collection<int, array<string, string>>
     */
    public function listUsers(): Collection
    {
        return User::query()
            ->with(['role:id,name', 'branch:id,name'])
            ->orderBy('id')
            ->get()
            ->map(fn (User $user) => [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role?->name ?? 'Kasir',
                'branch' => $user->branch?->name ?? 'Semua Cabang',
                'status' => $user->is_active ? 'Aktif' : 'Nonaktif',
            ]);
    }
}
