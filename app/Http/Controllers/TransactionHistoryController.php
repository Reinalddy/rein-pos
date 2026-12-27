<?php

namespace App\Http\Controllers;

use App\Services\BranchContextService;
use App\Services\TransactionHistoryService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TransactionHistoryController extends Controller
{
    public function __construct(
        private readonly TransactionHistoryService $historyService,
        private readonly BranchContextService $branchContext,
    ) {}

    public function index(Request $request): Response
    {
        $branchId = $this->branchContext->resolveActiveBranchId($request);

        $period = (string) $request->query('period', 'all');

        return Inertia::render('RiwayatTransaksi', [
            'transactions' => $this->historyService->listForBranch($branchId, $period),
            'period' => $period,
        ]);
    }
}
