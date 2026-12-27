<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Services\TransactionHistoryService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TransactionHistoryController extends Controller
{
    public function __construct(
        private readonly TransactionHistoryService $historyService,
    ) {}

    public function index(Request $request): Response
    {
        $branchId = $request->user()?->branch_id
            ?? Branch::query()->orderBy('id')->value('id');

        $period = (string) $request->query('period', 'all');

        return Inertia::render('RiwayatTransaksi', [
            'transactions' => $this->historyService->listForBranch($branchId, $period),
            'period' => $period,
        ]);
    }
}
