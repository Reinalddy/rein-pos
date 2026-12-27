import type { ExpenseCategory, ExpenseRecord } from '@/types/expense';

export const EXPENSE_CATEGORIES: ExpenseCategory[] = [
    'Listrik',
    'Gaji',
    'Perlengkapan',
    'Sewa',
    'Lainnya',
];

export const EXPENSE_CATEGORY_BADGE_CLASS: Record<ExpenseCategory, string> = {
    Listrik: 'bg-amber-600 text-white',
    Gaji: 'bg-emerald-600 text-white',
    Perlengkapan: 'bg-purple-600 text-white',
    Sewa: 'bg-blue-600 text-white',
    Lainnya: 'bg-neutral-60 text-white',
};

export const SAMPLE_EXPENSES: ExpenseRecord[] = [
    {
        id: '1',
        dateTime: '22/12/2025 12:00',
        category: 'Listrik',
        description: 'Bayar listrik bulan desember',
        amount: 850000,
        user: 'Owner',
    },
    {
        id: '2',
        dateTime: '22/12/2025 12:00',
        category: 'Gaji',
        description: 'Gaji mingguan karyawan 1-15 oktober',
        amount: 3500000,
        user: 'Owner',
    },
    {
        id: '3',
        dateTime: '22/12/2025 12:00',
        category: 'Perlengkapan',
        description: 'Beli kantong plastik',
        amount: 250000,
        user: 'Owner',
    },
    {
        id: '4',
        dateTime: '22/12/2025 12:00',
        category: 'Sewa',
        description: 'Sewa toko bulan oktober',
        amount: 5000000,
        user: 'Owner',
    },
];
