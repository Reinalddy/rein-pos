export type TransactionStatus = 'Lunas' | 'Batal';

export type TransactionPaymentMethod = 'Tunai' | 'QRIS' | 'Debit';

export type TransactionPeriodFilter = 'all' | 'today' | 'week' | 'month';

export interface TransactionLineItem {
    name: string;
    qty: number;
    price: number;
}

export interface TransactionRecord {
    id: string;
    code: string;
    dateTime: string;
    cashier: string;
    totalItems: number;
    totalPayment: number;
    grossProfit: number;
    paymentMethod: TransactionPaymentMethod;
    status: TransactionStatus;
    items: TransactionLineItem[];
}
