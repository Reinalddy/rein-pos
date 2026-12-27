<?php

namespace App\Http\Controllers;

use App\Http\Requests\Inventory\StoreProductRequest;
use App\Http\Requests\Inventory\UpdateProductRequest;
use App\Models\Branch;
use App\Models\BranchProduct;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class InventoryController extends Controller
{
    public function index(Request $request): Response
    {
        $branchId = $this->resolveBranchId($request);

        $products = Product::query()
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

        return Inertia::render('BarangStok', [
            'items' => $products,
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $branchId = $this->resolveBranchId($request);

        DB::beginTransaction();

        try {
            $category = Category::firstOrCreate(
                ['slug' => Str::slug($data['category'])],
                ['name' => $data['category']]
            );

            $product = Product::create([
                'category_id' => $category->id,
                'code' => $data['code'],
                'barcode' => $data['barcode'] ?: null,
                'name' => $data['name'],
                'description' => $data['description'] ?: null,
                'image_path' => $data['image'] ?: null,
                'unit' => $data['unit'],
                'buy_price' => $data['buyPrice'],
                'sell_price' => $data['sellPrice'],
                'is_active' => $data['status'] === 'Aktif',
            ]);

            $now = now();
            $branchProductRows = Branch::query()
                ->pluck('id')
                ->map(fn (int $id) => [
                    'branch_id' => $id,
                    'product_id' => $product->id,
                    'stock' => $id === $branchId ? $data['stock'] : 0,
                    'min_stock' => $data['minStock'],
                    'is_active' => $data['status'] === 'Aktif',
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
                ->all();

            if ($branchProductRows !== []) {
                BranchProduct::insert($branchProductRows);
            }

            if ($branchId && $data['stock'] > 0) {
                StockMovement::create([
                    'branch_id' => $branchId,
                    'product_id' => $product->id,
                    'user_id' => $request->user()?->id,
                    'type' => 'in',
                    'quantity' => $data['stock'],
                    'stock_before' => 0,
                    'stock_after' => $data['stock'],
                    'reference_type' => 'manual',
                    'notes' => 'Stok awal barang baru',
                ]);
            }

            DB::commit();

            return back()->with('success', 'Data berhasil ditambahkan');
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('InventoryController@store failed', [
                'user_id' => $request->user()?->id,
                'branch_id' => $branchId,
                'payload' => collect($data)->except('image')->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors([
                'server' => 'Gagal menyimpan barang baru. Silakan coba lagi.',
            ]);
        }
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        $branchId = $this->resolveBranchId($request);

        DB::beginTransaction();

        try {
            $category = Category::firstOrCreate(
                ['slug' => Str::slug($data['category'])],
                ['name' => $data['category']]
            );

            $product->update([
                'category_id' => $category->id,
                'code' => $data['code'],
                'barcode' => $data['barcode'] ?: null,
                'name' => $data['name'],
                'description' => $data['description'] ?: null,
                'image_path' => $data['image'] ?: null,
                'unit' => $data['unit'],
                'buy_price' => $data['buyPrice'],
                'sell_price' => $data['sellPrice'],
                'is_active' => $data['status'] === 'Aktif',
            ]);

            if ($branchId) {
                $branchProduct = BranchProduct::firstOrCreate(
                    ['branch_id' => $branchId, 'product_id' => $product->id],
                    ['stock' => 0, 'min_stock' => $data['minStock'], 'is_active' => true]
                );

                $stockBefore = $branchProduct->stock;
                $stockAfter = (int) $data['stock'];

                $branchProduct->update([
                    'stock' => $stockAfter,
                    'min_stock' => $data['minStock'],
                    'is_active' => $data['status'] === 'Aktif',
                ]);

                if ($stockBefore !== $stockAfter) {
                    StockMovement::create([
                        'branch_id' => $branchId,
                        'product_id' => $product->id,
                        'user_id' => $request->user()?->id,
                        'type' => 'adjustment',
                        'quantity' => $stockAfter - $stockBefore,
                        'stock_before' => $stockBefore,
                        'stock_after' => $stockAfter,
                        'reference_type' => 'manual',
                        'notes' => 'Penyesuaian stok dari edit barang',
                    ]);
                }
            }

            DB::commit();

            return back()->with('success', 'Data berhasil diperbarui');
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('InventoryController@update failed', [
                'product_id' => $product->id,
                'user_id' => $request->user()?->id,
                'branch_id' => $branchId,
                'payload' => collect($data)->except('image')->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors([
                'server' => 'Gagal memperbarui data barang. Silakan coba lagi.',
            ]);
        }
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $product->delete();

            DB::commit();

            return back()->with('success', 'Data berhasil dihapus');
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('InventoryController@destroy failed', [
                'product_id' => $product->id,
                'user_id' => $request->user()?->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors([
                'server' => 'Gagal menghapus data barang. Silakan coba lagi.',
            ]);
        }
    }

    private function resolveBranchId(Request $request): ?int
    {
        return $request->user()?->branch_id
            ?? Branch::query()->orderBy('id')->value('id');
    }
}
