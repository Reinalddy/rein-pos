<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ExpenseService
{
    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function listForBranch(?int $branchId, string $period = 'all'): Collection
    {
        return Expense::query()
            ->when($branchId, fn (Builder $query) => $query->where('branch_id', $branchId))
            ->when($period === 'today', fn (Builder $query) => $query->whereDate('expense_date', today()))
            ->when($period === 'week', fn (Builder $query) => $query->where('expense_date', '>=', now()->subDays(7)))
            ->when($period === 'month', fn (Builder $query) => $query->whereMonth('expense_date', now()->month)->whereYear('expense_date', now()->year))
            ->with(['category:id,name', 'user:id,name'])
            ->latest('expense_date')
            ->get()
            ->map(fn (Expense $expense) => [
                'id' => (string) $expense->id,
                'dateTime' => $expense->expense_date?->format('d/m/Y H:i') ?? '-',
                'category' => $expense->category?->name ?? 'Lainnya',
                'description' => $expense->description,
                'amount' => $expense->amount,
                'user' => $expense->user?->name ?? 'Owner',
            ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, int $branchId, ?int $userId): Expense
    {
        $categoryId = $this->resolveCategoryId($data['category']);

        return Expense::create([
            'branch_id' => $branchId,
            'expense_category_id' => $categoryId,
            'user_id' => $userId,
            'description' => $data['description'],
            'amount' => (int) $data['amount'],
            'expense_date' => now(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Expense $expense, array $data): Expense
    {
        $categoryId = $this->resolveCategoryId($data['category']);

        $expense->update([
            'expense_category_id' => $categoryId,
            'description' => $data['description'],
            'amount' => (int) $data['amount'],
        ]);

        return $expense;
    }

    public function delete(Expense $expense): void
    {
        $expense->delete();
    }

    private function resolveCategoryId(string $categoryName): int
    {
        return ExpenseCategory::firstOrCreate(
            ['name' => $categoryName],
            ['color' => 'neutral']
        )->id;
    }
}
