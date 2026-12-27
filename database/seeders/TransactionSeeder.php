<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::where('code', 'CBG-001')->first();
        $cashier = User::where('email', 'kasir@sumberrezeki.id')->first();

        if (! $branch) {
            return;
        }

        $mieSpecial = Product::where('code', 'BRG-0S2')->first();
        $ocha = Product::where('code', 'BRG-003')->first();
        $esTeh = Product::where('code', 'BRG-002')->first();

        if (! $mieSpecial || ! $ocha || ! $esTeh) {
            return;
        }

        $trx1 = Transaction::firstOrCreate(
            ['invoice_number' => 'TRX-2025-001'],
            [
                'branch_id' => $branch->id,
                'user_id' => $cashier?->id,
                'subtotal' => 34000,
                'discount_type' => 'percent',
                'discount_value' => 0,
                'discount_amount' => 0,
                'tax_enabled' => true,
                'tax_amount' => 3740,
                'total_amount' => 37740,
                'paid_amount' => 50000,
                'change_amount' => 12260,
                'total_cost' => 18000,
                'payment_method' => 'tunai',
                'status' => 'paid',
                'transacted_at' => now()->subHours(4),
            ]
        );

        if ($trx1->wasRecentlyCreated) {
            TransactionItem::create([
                'transaction_id' => $trx1->id,
                'product_id' => $mieSpecial->id,
                'product_code' => $mieSpecial->code,
                'product_name' => $mieSpecial->name,
                'buy_price' => $mieSpecial->buy_price,
                'sell_price' => $mieSpecial->sell_price,
                'quantity' => 1,
                'subtotal' => 18000,
            ]);
            TransactionItem::create([
                'transaction_id' => $trx1->id,
                'product_id' => $ocha->id,
                'product_code' => $ocha->code,
                'product_name' => $ocha->name,
                'buy_price' => $ocha->buy_price,
                'sell_price' => $ocha->sell_price,
                'quantity' => 2,
                'subtotal' => 16000,
            ]);
        }

        $trx2 = Transaction::firstOrCreate(
            ['invoice_number' => 'TRX-2025-002'],
            [
                'branch_id' => $branch->id,
                'user_id' => $cashier?->id,
                'subtotal' => 8000,
                'discount_type' => 'percent',
                'discount_value' => 0,
                'discount_amount' => 0,
                'tax_enabled' => true,
                'tax_amount' => 880,
                'total_amount' => 8880,
                'paid_amount' => 8880,
                'change_amount' => 0,
                'total_cost' => 4000,
                'payment_method' => 'qris',
                'status' => 'paid',
                'transacted_at' => now()->subHours(2),
            ]
        );

        if ($trx2->wasRecentlyCreated) {
            TransactionItem::create([
                'transaction_id' => $trx2->id,
                'product_id' => $esTeh->id,
                'product_code' => $esTeh->code,
                'product_name' => $esTeh->name,
                'buy_price' => $esTeh->buy_price,
                'sell_price' => $esTeh->sell_price,
                'quantity' => 1,
                'subtotal' => 8000,
            ]);
        }
    }
}
