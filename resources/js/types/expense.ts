export type ExpenseCategory =
    | 'Listrik'
    | 'Gaji'
    | 'Perlengkapan'
    | 'Sewa'
    | 'Lainnya';

export type ExpensePeriodFilter = 'all' | 'today' | 'week' | 'month';

export interface ExpenseRecord {
    id: string;
    dateTime: string;
    category: ExpenseCategory;
    description: string;
    amount: number;
    user: string;
}

export type ExpenseFormData = Omit<ExpenseRecord, 'id'>;
