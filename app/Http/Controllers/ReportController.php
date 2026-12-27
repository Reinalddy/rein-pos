<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportService $reportService,
    ) {}

    public function index(Request $request): Response
    {
        $branchId = $request->user()?->branch_id
            ?? Branch::query()->orderBy('id')->value('id');

        $period = (string) $request->query('period', 'all');

        return Inertia::render('Laporan', [
            ...$this->reportService->buildForBranch($branchId, $period),
            'period' => $period,
        ]);
    }
}
