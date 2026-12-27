<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\StoreSetting;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $pusat = Branch::updateOrCreate(
            ['code' => 'CBG-001'],
            [
                'name' => 'Toko Sumber Rezeki - Pusat',
                'address' => 'Jl. Merdeka Kendala, KM.14.C',
                'phone' => '+6281234567890',
                'whatsapp' => '+6281234567890',
                'is_active' => true,
            ]
        );

        Branch::updateOrCreate(
            ['code' => 'CBG-002'],
            [
                'name' => 'Toko Sumber Rezeki - Cabang 2',
                'address' => 'Jl. Sudirman No. 45',
                'phone' => '+6281234567891',
                'whatsapp' => '+6281234567891',
                'is_active' => true,
            ]
        );

        StoreSetting::updateOrCreate(
            ['branch_id' => $pusat->id],
            [
                'store_name' => 'Toko Sumber Rezeki',
                'address' => 'Jl. Merdeka Kendala, KM.14.C',
                'phone' => '+6281234567890',
                'whatsapp' => '+6281234567890',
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
}
