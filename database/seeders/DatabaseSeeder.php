<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            BranchSeeder::class,
        ]);

        $ownerRole = Role::where('slug', 'owner')->first();
        $kasirRole = Role::where('slug', 'kasir')->first();
        $pusatBranch = Branch::where('code', 'CBG-001')->first();

        User::updateOrCreate(
            ['email' => 'owner@sumberrezeki.id'],
            [
                'name' => 'Owner Toko',
                'password' => 'password',
                'role_id' => $ownerRole?->id,
                'branch_id' => null,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir@sumberrezeki.id'],
            [
                'name' => 'Akbar Hidayat',
                'password' => 'password',
                'role_id' => $kasirRole?->id,
                'branch_id' => $pusatBranch?->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->call([
            CategoryAndProductSeeder::class,
            ExpenseSeeder::class,
            TransactionSeeder::class,
        ]);
    }
}
