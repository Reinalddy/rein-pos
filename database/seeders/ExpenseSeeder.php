<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Listrik', 'color' => 'amber'],
            ['name' => 'Gaji', 'color' => 'emerald'],
            ['name' => 'Perlengkapan', 'color' => 'purple'],
            ['name' => 'Sewa', 'color' => 'blue'],
            ['name' => 'Lainnya', 'color' => 'neutral'],
        ];

        $catMap = [];
        foreach ($categories as $cat) {
            $record = ExpenseCategory::updateOrCreate(['name' => $cat['name']], $cat);
            $catMap[$cat['name']] = $record->id;
        }

        $branch = Branch::where('code', 'CBG-001')->first();
        $owner = User::where('email', 'owner@sumberrezeki.id')->first();

        if (! $branch) {
            return;
        }

        $expenses = [
            ['category' => 'Listrik', 'description' => 'Bayar listrik bulan desember', 'amount' => 850000],
            ['category' => 'Gaji', 'description' => 'Gaji mingguan karyawan 1-15 oktober', 'amount' => 3500000],
            ['category' => 'Perlengkapan', 'description' => 'Beli kantong plastik', 'amount' => 250000],
            ['category' => 'Sewa', 'description' => 'Sewa toko bulan oktober', 'amount' => 5000000],
        ];

        foreach ($expenses as $exp) {
            Expense::firstOrCreate(
                [
                    'branch_id' => $branch->id,
                    'description' => $exp['description'],
                ],
                [
                    'expense_category_id' => $catMap[$exp['category']],
                    'user_id' => $owner?->id,
                    'amount' => $exp['amount'],
                    'expense_date' => now()->subDays(2),
                ]
            );
        }
    }
}
