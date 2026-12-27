<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['slug' => 'pos.access', 'name' => 'Kasir (Proses Transaksi)', 'group' => 'Operasional'],
            ['slug' => 'transactions.view', 'name' => 'Riwayat Transaksi', 'group' => 'Operasional'],
            ['slug' => 'inventory.manage', 'name' => 'Barang & Stok', 'group' => 'Inventori'],
            ['slug' => 'reports.view', 'name' => 'Laporan Keuangan', 'group' => 'Keuangan'],
            ['slug' => 'expenses.manage', 'name' => 'Pengeluaran Toko', 'group' => 'Keuangan'],
            ['slug' => 'settings.manage', 'name' => 'Pengaturan Toko', 'group' => 'Sistem'],
            ['slug' => 'users.manage', 'name' => 'Manajemen Pengguna & RBAC', 'group' => 'Sistem'],
        ];

        $map = [];
        foreach ($permissions as $item) {
            $record = Permission::updateOrCreate(['slug' => $item['slug']], $item);
            $map[$item['slug']] = $record->id;
        }

        $owner = Role::where('slug', 'owner')->first();
        $admin = Role::where('slug', 'admin')->first();
        $kasir = Role::where('slug', 'kasir')->first();

        $owner?->permissions()->sync(array_values($map));
        $admin?->permissions()->sync(array_values($map));
        $kasir?->permissions()->sync([
            $map['pos.access'],
        ]);
    }
}
