export type ProductCategory = 'Makanan' | 'Minuman' | 'Lainnya';

export type CategoryFilter = 'Semua produk' | ProductCategory;

export type DiscountType = 'percent' | 'fixed';

export type PaymentMethod = 'tunai' | 'qris' | 'debit';

export interface PosProduct {
    id: string;
    sku: string;
    name: string;
    category: ProductCategory;
    price: number;
    stock: number;
    image: string;
}

export interface PosCartItem {
    product: PosProduct;
    quantity: number;
}

export interface PosNavItem {
    id: string;
    label: string;
    href: string;
    active?: boolean;
}
