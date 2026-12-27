import type { ProductCategory } from '@/types/pos';

export type InventoryStatus = 'Aktif' | 'Nonaktif';

export type InventoryUnit = 'Botol' | 'Cup' | 'Pcs' | 'Box' | 'Kg';

export interface InventoryItem {
    id: string;
    code: string;
    barcode?: string;
    name: string;
    description?: string;
    image?: string | null;
    category: ProductCategory;
    unit: InventoryUnit;
    buyPrice: number;
    sellPrice: number;
    stock: number;
    minStock: number;
    status: InventoryStatus;
}

export type InventoryFormData = Omit<InventoryItem, 'id'>;
