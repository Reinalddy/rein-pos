<?php

namespace App\Http\Controllers;

use App\Http\Requests\Pos\StoreTransactionRequest;
use App\Models\Branch;
use App\Models\Category;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Services\BranchContextService;
use App\Services\PosCheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class PosController extends Controller
{
    private const DEFAULT_IMAGE = 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80';

    public function __construct(
        private readonly PosCheckoutService $checkoutService,
        private readonly BranchContextService $branchContext,
    ) {}

    public function index(Request $request): Response
    {
        $branchId = $this->resolveBranchId($request);

        $storeSetting = StoreSetting::query()
            ->where('branch_id', $branchId)
            ->orWhereNull('branch_id')
            ->orderByRaw('branch_id IS NULL')
            ->first();

        $products = Product::query()
            ->where('is_active', true)
            ->with([
                'category',
                'branchProducts' => fn ($query) => $query->where('branch_id', $branchId),
            ])
            ->orderBy('name')
            ->get()
            ->map(function (Product $product) {
                $branchProduct = $product->branchProducts->first();

                return [
                    'id' => (string) $product->id,
                    'sku' => $product->code,
                    'name' => $product->name,
                    'category' => $product->category?->name ?? 'Lainnya',
                    'price' => $branchProduct?->sell_price_override ?? $product->sell_price,
                    'stock' => $branchProduct?->stock ?? 0,
                    'image' => $product->image_path ?: self::DEFAULT_IMAGE,
                ];
            });

        $categories = Category::query()
            ->orderBy('id')
            ->pluck('name')
            ->prepend('Semua produk')
            ->values();

        return Inertia::render('Dashboard', [
            'products' => $products,
            'categories' => $categories,
            'storeName' => $storeSetting?->store_name ?? 'Toko Sumber Rezeki',
        ]);
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $branchId = $this->resolveBranchId($request);

        if (! $branchId) {
            return back()->withErrors(['server' => 'Cabang aktif tidak ditemukan.']);
        }

        DB::beginTransaction();

        try {
            $transaction = $this->checkoutService->process(
                data: $data,
                branchId: $branchId,
                userId: $request->user()?->id,
            );

            DB::commit();

            return back()->with('success', "Transaksi {$transaction->invoice_number} berhasil disimpan");
        } catch (ValidationException $e) {
            DB::rollBack();

            throw $e;
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('PosController@store failed', [
                'user_id' => $request->user()?->id,
                'branch_id' => $branchId,
                'payload' => $data,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors([
                'server' => 'Gagal memproses transaksi. Silakan coba lagi.',
            ]);
        }
    }

    private function resolveBranchId(Request $request): ?int
    {
        return $this->branchContext->resolveActiveBranchId($request);
    }
}
