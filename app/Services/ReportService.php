<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\Transaction;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ReportService
{
    /**
     * @return array<string, mixed>
     */
    public function buildForBranch(?int $branchId, string $period = 'all'): array
    {
        $transactions = Transaction::query()
            ->where('status', 'paid')
            ->when($branchId, fn (Builder $q) => $q->where('branch_id', $branchId))
            ->when($period === '7d', fn (Builder $q) => $q->where('transacted_at', '>=', now()->subDays(7)))
            ->when($period === '30d', fn (Builder $q) => $q->where('transacted_at', '>=', now()->subDays(30)))
            ->when($period === 'month', fn (Builder $q) => $q->whereMonth('transacted_at', now()->month)->whereYear('transacted_at', now()->year))
            ->orderBy('transacted_at')
            ->get();

        $expenses = Expense::query()
            ->when($branchId, fn (Builder $q) => $q->where('branch_id', $branchId))
            ->when($period === '7d', fn (Builder $q) => $q->where('expense_date', '>=', now()->subDays(7)))
            ->when($period === '30d', fn (Builder $q) => $q->where('expense_date', '>=', now()->subDays(30)))
            ->when($period === 'month', fn (Builder $q) => $q->whereMonth('expense_date', now()->month)->whereYear('expense_date', now()->year))
            ->orderBy('expense_date')
            ->get();

        $totalIncome = (int) $transactions->sum('total_amount');
        $totalExpense = (int) $expenses->sum('amount');
        $totalCost = (int) $transactions->sum('total_cost');
        $totalTax = (int) $transactions->sum('tax_amount');
        $grossProfit = max(0, $totalIncome - $totalTax - $totalCost);

        $dailySeries = $this->buildDailySeries($transactions, $expenses);
        $paymentStats = $this->buildPaymentMethodStats($transactions);
        $comparisonBars = array_slice($dailySeries, -4);

        return [
            'summary' => [
                'totalTransactions' => $transactions->count(),
                'totalIncome' => $totalIncome,
                'totalExpense' => $totalExpense,
                'grossProfit' => $grossProfit,
            ],
            'dailyData' => $dailySeries,
            'paymentStats' => $paymentStats,
            'comparisonBars' => array_map(fn (array $row) => [
                'label' => $row['label'],
                'income' => $row['income'],
                'expense' => $row['expense'],
            ], $comparisonBars),
        ];
    }

    /**
     * @param  Collection<int, Transaction>  $transactions
     * @param  Collection<int, Expense>  $expenses
     * @return array<int, array{label: string, fullDate: string, income: int, expense: int}>
     */
    private function buildDailySeries(Collection $transactions, Collection $expenses): array
    {
        $incomeByDate = $transactions->groupBy(
            fn (Transaction $t) => $t->transacted_at?->format('Y-m-d') ?? now()->format('Y-m-d')
        );
        $expenseByDate = $expenses->groupBy(
            fn (Expense $e) => $e->expense_date?->format('Y-m-d') ?? now()->format('Y-m-d')
        );

        $series = [];
        for ($i = 5; $i >= 0; $i--) {
            /** @var CarbonInterface $date */
            $date = now()->subDays($i);
            $key = $date->format('Y-m-d');

            $series[] = [
                'label' => $date->translatedFormat('d M'),
                'fullDate' => $date->translatedFormat('d F Y'),
                'income' => (int) ($incomeByDate->get($key)?->sum('total_amount') ?? 0),
                'expense' => (int) ($expenseByDate->get($key)?->sum('amount') ?? 0),
            ];
        }

        return $series;
    }

    /**
     * @param  Collection<int, Transaction>  $transactions
     * @return array<int, array{label: string, count: int, percentage: float, color: string}>
     */
    private function buildPaymentMethodStats(Collection $transactions): array
    {
        $total = max(1, $transactions->count());
        $methods = [
            'tunai' => ['label' => 'Tunai', 'color' => '#16A34A'],
            'qris' => ['label' => 'QRIS', 'color' => '#F59E0B'],
            'debit' => ['label' => 'Debit', 'color' => '#0EA5E9'],
        ];

        $stats = [];
        foreach ($methods as $key => $meta) {
            $count = $transactions->where('payment_method', $key)->count();
            $stats[] = [
                'label' => $meta['label'],
                'count' => $count,
                'percentage' => $transactions->isEmpty() ? 0.0 : round(($count / $total) * 100, 2),
                'color' => $meta['color'],
            ];
        }

        return $stats;
    }
}
