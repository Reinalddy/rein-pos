<script setup lang="ts">
import { Search, X } from '@lucide/vue';
import type { ProductCategory } from '@/types/pos';

const selectedCategory = defineModel<'Semua kategori' | ProductCategory>(
    'category',
    { default: 'Semua kategori' },
);
const searchQuery = defineModel<string>('search', { default: '' });

const categories: Array<'Semua kategori' | ProductCategory> = [
    'Semua kategori',
    'Makanan',
    'Minuman',
    'Lainnya',
];
</script>

<template>
    <div
        class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
    >
        <!-- Category Select -->
        <select
            v-model="selectedCategory"
            aria-label="Filter kategori barang"
            class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-xs font-medium text-neutral-90 shadow-pos-xs focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none sm:w-48 sm:text-sm dark:border-neutral-80 dark:bg-neutral-90 dark:text-neutral-10"
        >
            <option v-for="cat in categories" :key="cat" :value="cat">
                {{ cat }}
            </option>
        </select>

        <!-- Search Input -->
        <div class="relative w-full sm:max-w-xs">
            <Search
                class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-neutral-60"
            />
            <input
                v-model="searchQuery"
                type="text"
                placeholder="Cari nama atau kode barang..."
                class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 pr-9 pl-10 text-xs text-neutral-100 shadow-pos-xs transition-all placeholder:text-neutral-60 focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none sm:text-sm dark:border-neutral-80 dark:bg-neutral-90 dark:text-neutral-10"
            />
            <button
                v-if="searchQuery"
                type="button"
                class="absolute top-1/2 right-2.5 -translate-y-1/2 rounded-md p-1 text-neutral-60 hover:bg-neutral-20 hover:text-neutral-90 dark:hover:bg-neutral-80"
                aria-label="Hapus pencarian"
                @click="searchQuery = ''"
            >
                <X class="size-3.5" />
            </button>
        </div>
    </div>
</template>
