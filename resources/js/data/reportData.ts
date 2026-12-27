import type {
    ComparisonBarItem,
    DailyReportPoint,
    PaymentMethodStat,
} from '@/types/report';

export const REPORT_SUMMARY = {
    totalTransactions: 54,
    totalIncome: 13100000,
    totalExpense: 8000000,
    grossProfit: 5100000,
};

export const DAILY_REPORT_DATA: DailyReportPoint[] = [
    {
        label: '10 Nov',
        fullDate: '10 November 2025',
        income: 1280000,
        expense: 550000,
    },
    {
        label: '11 Nov',
        fullDate: '11 November 2025',
        income: 1180000,
        expense: 1150000,
    },
    {
        label: '12 Nov',
        fullDate: '12 November 2025',
        income: 800000,
        expense: 900000,
    },
    {
        label: '13 Nov',
        fullDate: '13 November 2025',
        income: 1100000,
        expense: 720000,
    },
    {
        label: '14 Nov',
        fullDate: '14 November 2025',
        income: 680000,
        expense: 610000,
    },
    {
        label: '15 Nov',
        fullDate: '15 November 2025',
        income: 1280000,
        expense: 840000,
    },
];

export const PAYMENT_METHOD_STATS: PaymentMethodStat[] = [
    { label: 'Tunai', count: 1, percentage: 33.33, color: '#16A34A' },
    { label: 'QRIS', count: 1, percentage: 33.33, color: '#F59E0B' },
    { label: 'Debit', count: 1, percentage: 33.33, color: '#0EA5E9' },
];

export const COMPARISON_BAR_DATA: ComparisonBarItem[] = [
    { label: '10 Nov', income: 1750000, expense: 550000 },
    { label: '11 Nov', income: 3050000, expense: 1200000 },
    { label: '12 Nov', income: 2500000, expense: 2720000 },
    { label: '15 Nov', income: 2500000, expense: 2720000 },
];
