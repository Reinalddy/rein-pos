<?php

namespace App\Http\Controllers;

use App\Services\BranchContextService;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportService $reportService,
        private readonly BranchContextService $branchContext,
    ) {}

    public function index(Request $request): Response
    {
        $branchId = $this->branchContext->resolveActiveBranchId($request);

        $period = (string) $request->query('period', 'all');

        return Inertia::render('Laporan', [
            ...$this->reportService->buildForBranch($branchId, $period),
            'period' => $period,
        ]);
    }
}
