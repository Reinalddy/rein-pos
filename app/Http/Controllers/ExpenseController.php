<?php

namespace App\Http\Controllers;

use App\Http\Requests\Expense\StoreExpenseRequest;
use App\Models\Branch;
use App\Models\Expense;
use App\Services\BranchContextService;
use App\Services\ExpenseService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class ExpenseController extends Controller
{
    public function __construct(
        private readonly ExpenseService $expenseService,
        private readonly BranchContextService $branchContext,
    ) {}

    public function index(Request $request): Response
    {
        $branchId = $this->resolveBranchId($request);
        $period = (string) $request->query('period', 'all');

        return Inertia::render('Pengeluaran', [
            'expenses' => $this->expenseService->listForBranch($branchId, $period),
            'period' => $period,
        ]);
    }

    public function store(StoreExpenseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $branchId = $this->resolveBranchId($request);

        if (! $branchId) {
            return back()->withErrors(['server' => 'Cabang aktif tidak ditemukan.']);
        }

        DB::beginTransaction();

        try {
            $this->expenseService->create($data, $branchId, $request->user()?->id);

            DB::commit();

            return back()->with('success', 'Pengeluaran berhasil ditambahkan');
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('ExpenseController@store failed', [
                'user_id' => $request->user()?->id,
                'branch_id' => $branchId,
                'payload' => $data,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors(['server' => 'Gagal menyimpan pengeluaran.']);
        }
    }

    public function update(StoreExpenseRequest $request, Expense $expense): RedirectResponse
    {
        $data = $request->validated();

        DB::beginTransaction();

        try {
            $this->expenseService->update($expense, $data);

            DB::commit();

            return back()->with('success', 'Pengeluaran berhasil diperbarui');
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('ExpenseController@update failed', [
                'expense_id' => $expense->id,
                'user_id' => $request->user()?->id,
                'payload' => $data,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors(['server' => 'Gagal memperbarui pengeluaran.']);
        }
    }

    public function destroy(Request $request, Expense $expense): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $this->expenseService->delete($expense);

            DB::commit();

            return back()->with('success', 'Pengeluaran berhasil dihapus');
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('ExpenseController@destroy failed', [
                'expense_id' => $expense->id,
                'user_id' => $request->user()?->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors(['server' => 'Gagal menghapus pengeluaran.']);
        }
    }

    private function resolveBranchId(Request $request): ?int
    {
        return $this->branchContext->resolveActiveBranchId($request);
    }
}
