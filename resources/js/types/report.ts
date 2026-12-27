export type ReportTab = 'pendapatan' | 'pengeluaran' | 'perbandingan';

export type ReportPeriod = 'all' | '7d' | '30d' | 'month';

export interface DailyReportPoint {
    label: string;
    fullDate: string;
    income: number;
    expense: number;
}

export interface PaymentMethodStat {
    label: string;
    count: number;
    percentage: number;
    color: string;
}

export interface ComparisonBarItem {
    label: string;
    income: number;
    expense: number;
}
