<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\BranchProduct;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CategoryAndProductSeeder extends Seeder
{
    public function run(): void
    {
        $makanan = Category::updateOrCreate(['slug' => 'makanan'], ['name' => 'Makanan']);
        $minuman = Category::updateOrCreate(['slug' => 'minuman'], ['name' => 'Minuman']);
        Category::updateOrCreate(['slug' => 'lainnya'], ['name' => 'Lainnya']);

        $products = [
            ['code' => 'BRG-001', 'name' => 'Air Mineral 600ml', 'category_id' => $minuman->id, 'unit' => 'Botol', 'buy_price' => 3000, 'sell_price' => 5000, 'stock' => 120, 'min_stock' => 20],
            ['code' => 'BRG-002', 'name' => 'Es Teh Jumbo', 'category_id' => $minuman->id, 'unit' => 'Cup', 'buy_price' => 4000, 'sell_price' => 8000, 'stock' => 81, 'min_stock' => 20],
            ['code' => 'BRG-003', 'name' => 'Ochaa 500ml', 'category_id' => $minuman->id, 'unit' => 'Botol', 'buy_price' => 4000, 'sell_price' => 8000, 'stock' => 32, 'min_stock' => 20],
            ['code' => 'BRG-0B3', 'name' => 'Roti Bakar Madu', 'category_id' => $makanan->id, 'unit' => 'Pcs', 'buy_price' => 8000, 'sell_price' => 15000, 'stock' => 32, 'min_stock' => 20],
            ['code' => 'BRG-0A1', 'name' => 'Martabak Manis Coklat', 'category_id' => $makanan->id, 'unit' => 'Pcs', 'buy_price' => 7500, 'sell_price' => 15000, 'stock' => 3, 'min_stock' => 20],
            ['code' => 'BRG-0S1', 'name' => 'Mie Goreng Telur', 'category_id' => $makanan->id, 'unit' => 'Pcs', 'buy_price' => 6000, 'sell_price' => 12000, 'stock' => 120, 'min_stock' => 20],
            ['code' => 'BRG-0S2', 'name' => 'Mie Goreng Telur + Sosis + Bakso', 'category_id' => $makanan->id, 'unit' => 'Pcs', 'buy_price' => 10000, 'sell_price' => 18000, 'stock' => 33, 'min_stock' => 20],
        ];

        $branches = Branch::all();

        foreach ($products as $item) {
            $product = Product::updateOrCreate(
                ['code' => $item['code']],
                [
                    'category_id' => $item['category_id'],
                    'name' => $item['name'],
                    'unit' => $item['unit'],
                    'buy_price' => $item['buy_price'],
                    'sell_price' => $item['sell_price'],
                    'is_active' => true,
                ]
            );

            foreach ($branches as $branch) {
                BranchProduct::updateOrCreate(
                    ['branch_id' => $branch->id, 'product_id' => $product->id],
                    [
                        'stock' => $item['stock'],
                        'min_stock' => $item['min_stock'],
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
