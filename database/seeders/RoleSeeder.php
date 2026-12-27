<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Owner',
                'slug' => 'owner',
                'description' => 'Akses penuh ke seluruh cabang, laporan, dan pengaturan.',
            ],
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Mengelola produk, stok, pengeluaran, dan laporan cabang.',
            ],
            [
                'name' => 'Kasir',
                'slug' => 'kasir',
                'description' => 'Memproses transaksi penjualan di kasir cabang.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
