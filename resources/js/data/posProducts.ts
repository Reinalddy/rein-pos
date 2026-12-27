import type { CategoryFilter, PosProduct } from '@/types/pos';

export const POS_CATEGORIES: CategoryFilter[] = [
    'Semua produk',
    'Makanan',
    'Minuman',
    'Lainnya',
];

export const SAMPLE_POS_PRODUCTS: PosProduct[] = [
    {
        id: '1',
        sku: 'BRG-051',
        name: 'Mie Goreng Telur',
        category: 'Makanan',
        price: 12000,
        stock: 120,
        image: 'https://images.unsplash.com/photo-1612929633738-8fe44f7ec841?auto=format&fit=crop&w=600&q=80',
    },
    {
        id: '2',
        sku: 'BRG-052',
        name: 'Mie Goreng Telur + Sosis + Bakso',
        category: 'Makanan',
        price: 18000,
        stock: 33,
        image: 'https://images.unsplash.com/photo-1585032226651-759b368d7246?auto=format&fit=crop&w=600&q=80',
    },
    {
        id: '3',
        sku: 'BRG-083',
        name: 'Roti Bakar Madu Rasa',
        category: 'Makanan',
        price: 15000,
        stock: 32,
        image: 'https://images.unsplash.com/photo-1484723091739-30a097e8f929?auto=format&fit=crop&w=600&q=80',
    },
    {
        id: '4',
        sku: 'BRG-0A1',
        name: 'Martabak Manis Coklat',
        category: 'Makanan',
        price: 15000,
        stock: 3,
        image: 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?auto=format&fit=crop&w=600&q=80',
    },
    {
        id: '5',
        sku: 'BRG-001',
        name: 'Air Mineral 600ml',
        category: 'Minuman',
        price: 5000,
        stock: 120,
        image: 'https://images.unsplash.com/photo-1560023907-5f339617ea30?auto=format&fit=crop&w=600&q=80',
    },
    {
        id: '6',
        sku: 'BRG-002',
        name: 'Es Teh Jumbo',
        category: 'Minuman',
        price: 8000,
        stock: 81,
        image: 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=600&q=80',
    },
    {
        id: '7',
        sku: 'BRG-003',
        name: 'Ocha 500ml',
        category: 'Minuman',
        price: 8000,
        stock: 32,
        image: 'https://images.unsplash.com/photo-1627435601361-ec25f5b1d0e5?auto=format&fit=crop&w=600&q=80',
    },
];
