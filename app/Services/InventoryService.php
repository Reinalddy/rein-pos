<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\BranchProduct;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class InventoryService
{
    public function __construct(
        private readonly ImageUploadService $imageUploadService,
    ) {}

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function listForBranch(?int $branchId): Collection
    {
        return Product::query()
            ->with([
                'category',
                'branchProducts' => fn ($query) => $query->where('branch_id', $branchId),
            ])
            ->latest('id')
            ->get()
            ->map(function (Product $product) {
                $branchProduct = $product->branchProducts->first();

                return [
                    'id' => (string) $product->id,
                    'code' => $product->code,
                    'barcode' => $product->barcode ?? '',
                    'name' => $product->name,
                    'description' => $product->description ?? '',
                    'image' => $product->image_path,
                    'category' => $product->category?->name ?? 'Lainnya',
                    'unit' => $product->unit,
                    'buyPrice' => $product->buy_price,
                    'sellPrice' => $branchProduct?->sell_price_override ?? $product->sell_price,
                    'stock' => $branchProduct?->stock ?? 0,
                    'minStock' => $branchProduct?->min_stock ?? 20,
                    'status' => $product->is_active ? 'Aktif' : 'Nonaktif',
                ];
            });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, ?int $branchId, ?int $userId): Product
    {
        $categoryId = $this->resolveCategoryId($data['category']);
        $isActive = $data['status'] === 'Aktif';
        $imagePath = $this->imageUploadService->storeBase64OrKeep($data['image'] ?? null, 'products');

        $product = Product::create([
            'category_id' => $categoryId,
            'code' => $data['code'],
            'barcode' => $data['barcode'] ?: null,
            'name' => $data['name'],
            'description' => $data['description'] ?: null,
            'image_path' => $imagePath,
            'unit' => $data['unit'],
            'buy_price' => $data['buyPrice'],
            'sell_price' => $data['sellPrice'],
            'is_active' => $isActive,
        ]);

        $this->seedBranchProducts(
            productId: $product->id,
            activeBranchId: $branchId,
            initialStock: (int) $data['stock'],
            minStock: (int) $data['minStock'],
            isActive: $isActive,
        );

        if ($branchId && (int) $data['stock'] > 0) {
            StockMovement::create([
                'branch_id' => $branchId,
                'product_id' => $product->id,
                'user_id' => $userId,
                'type' => 'in',
                'quantity' => (int) $data['stock'],
                'stock_before' => 0,
                'stock_after' => (int) $data['stock'],
                'reference_type' => 'manual',
                'notes' => 'Stok awal barang baru',
            ]);
        }

        return $product;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Product $product, array $data, ?int $branchId, ?int $userId): Product
    {
        $categoryId = $this->resolveCategoryId($data['category']);
        $isActive = $data['status'] === 'Aktif';
        $imagePath = $this->imageUploadService->storeBase64OrKeep($data['image'] ?? null, 'products');

        $product->update([
            'category_id' => $categoryId,
            'code' => $data['code'],
            'barcode' => $data['barcode'] ?: null,
            'name' => $data['name'],
            'description' => $data['description'] ?: null,
            'image_path' => $imagePath,
            'unit' => $data['unit'],
            'buy_price' => $data['buyPrice'],
            'sell_price' => $data['sellPrice'],
            'is_active' => $isActive,
        ]);

        if ($branchId) {
            $this->syncBranchStock(
                branchId: $branchId,
                productId: $product->id,
                newStock: (int) $data['stock'],
                minStock: (int) $data['minStock'],
                isActive: $isActive,
                userId: $userId,
            );
        }

        return $product;
    }

    public function delete(Product $product): void
    {
        $product->delete();
    }

    private function resolveCategoryId(string $categoryName): int
    {
        return Category::firstOrCreate(
            ['slug' => Str::slug($categoryName)],
            ['name' => $categoryName]
        )->id;
    }

    private function seedBranchProducts(
        int $productId,
        ?int $activeBranchId,
        int $initialStock,
        int $minStock,
        bool $isActive,
    ): void {
        $now = now();
        $rows = Branch::query()
            ->pluck('id')
            ->map(fn (int $id) => [
                'branch_id' => $id,
                'product_id' => $productId,
                'stock' => $id === $activeBranchId ? $initialStock : 0,
                'min_stock' => $minStock,
                'is_active' => $isActive,
                'created_at' => $now,
                'updated_at' => $now,
            ])
            ->all();

        if ($rows !== []) {
            BranchProduct::insert($rows);
        }
    }

    private function syncBranchStock(
        int $branchId,
        int $productId,
        int $newStock,
        int $minStock,
        bool $isActive,
        ?int $userId,
    ): void {
        $branchProduct = BranchProduct::firstOrCreate(
            ['branch_id' => $branchId, 'product_id' => $productId],
            ['stock' => 0, 'min_stock' => $minStock, 'is_active' => true]
        );

        $stockBefore = $branchProduct->stock;

        $branchProduct->update([
            'stock' => $newStock,
            'min_stock' => $minStock,
            'is_active' => $isActive,
        ]);

        if ($stockBefore !== $newStock) {
            StockMovement::create([
                'branch_id' => $branchId,
                'product_id' => $productId,
                'user_id' => $userId,
                'type' => 'adjustment',
                'quantity' => $newStock - $stockBefore,
                'stock_before' => $stockBefore,
                'stock_after' => $newStock,
                'reference_type' => 'manual',
                'notes' => 'Penyesuaian stok dari edit barang',
            ]);
        }
    }
}
