<?php

namespace App\Http\Controllers;

use App\Http\Requests\Inventory\StoreProductRequest;
use App\Http\Requests\Inventory\UpdateProductRequest;
use App\Models\Branch;
use App\Models\Product;
use App\Services\BranchContextService;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class InventoryController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventoryService,
        private readonly BranchContextService $branchContext,
    ) {}

    public function index(Request $request): Response
    {
        $branchId = $this->resolveBranchId($request);

        return Inertia::render('BarangStok', [
            'items' => $this->inventoryService->listForBranch($branchId),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $branchId = $this->resolveBranchId($request);

        DB::beginTransaction();

        try {
            $this->inventoryService->create(
                data: $data,
                branchId: $branchId,
                userId: $request->user()?->id,
            );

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
            $this->inventoryService->update(
                product: $product,
                data: $data,
                branchId: $branchId,
                userId: $request->user()?->id,
            );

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
            $this->inventoryService->delete($product);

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
        return $this->branchContext->resolveActiveBranchId($request);
    }
}
