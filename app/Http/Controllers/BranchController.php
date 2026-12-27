<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Services\BranchContextService;
use App\Services\BranchService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class BranchController extends Controller
{
    public function __construct(
        private readonly BranchService $branchService,
        private readonly BranchContextService $branchContext,
    ) {}

    public function switch(Request $request): RedirectResponse
    {
        $user = $request->user();
        if (! $user || $user->branch_id !== null) {
            abort(403, 'Hanya Owner yang dapat berpindah cabang.');
        }

        $data = $request->validate([
            'branch_id' => ['required', 'integer', 'exists:branches,id'],
        ]);

        $this->branchContext->switchBranch($request, (int) $data['branch_id']);

        return back()->with('success', 'Berhasil berpindah cabang');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('branches', 'code')->whereNull('deleted_at')],
            'name' => ['required', 'string', 'max:120'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'isActive' => ['required', 'boolean'],
        ]);

        DB::beginTransaction();

        try {
            $this->branchService->create($data);

            DB::commit();

            return back()->with('success', 'Cabang baru berhasil ditambahkan');
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('BranchController@store failed', [
                'user_id' => $request->user()?->id,
                'payload' => $data,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors(['server' => 'Gagal menambahkan cabang baru.']);
        }
    }

    public function update(Request $request, Branch $branch): RedirectResponse
    {
        $data = $request->validate([
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('branches', 'code')->ignore($branch->id)->whereNull('deleted_at'),
            ],
            'name' => ['required', 'string', 'max:120'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'isActive' => ['required', 'boolean'],
        ]);

        DB::beginTransaction();

        try {
            $this->branchService->update($branch, $data);

            DB::commit();

            return back()->with('success', 'Data cabang berhasil diperbarui');
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('BranchController@update failed', [
                'branch_id' => $branch->id,
                'user_id' => $request->user()?->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors(['server' => 'Gagal memperbarui data cabang.']);
        }
    }

    public function destroy(Request $request, Branch $branch): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $this->branchService->delete($branch);

            DB::commit();

            return back()->with('success', 'Cabang berhasil dihapus');
        } catch (ValidationException $e) {
            DB::rollBack();

            throw $e;
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('BranchController@destroy failed', [
                'branch_id' => $branch->id,
                'user_id' => $request->user()?->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors(['server' => 'Gagal menghapus cabang.']);
        }
    }
}
