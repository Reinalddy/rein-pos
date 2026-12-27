<script setup lang="ts">
import { INVENTORY_UNITS } from '@/data/inventoryItems';
import type { InventoryUnit } from '@/types/inventory';
import type { ProductCategory } from '@/types/pos';

const category = defineModel<ProductCategory>('category', { required: true });
const unit = defineModel<InventoryUnit>('unit', { required: true });
const buyPrice = defineModel<number>('buyPrice', { required: true });
const sellPrice = defineModel<number>('sellPrice', { required: true });
const stock = defineModel<number>('stock', { required: true });
const minStock = defineModel<number>('minStock', { required: true });
</script>

<template>
    <div class="space-y-3.5">
        <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
            <div>
                <label
                    class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                >
                    Kategori <span class="text-red-500">*</span>
                </label>
                <select
                    v-model="category"
                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                >
                    <option value="Makanan">Makanan</option>
                    <option value="Minuman">Minuman</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div>
                <label
                    class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                >
                    Satuan <span class="text-red-500">*</span>
                </label>
                <select
                    v-model="unit"
                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                >
                    <option v-for="u in INVENTORY_UNITS" :key="u" :value="u">
                        {{ u }}
                    </option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3.5">
            <div>
                <label
                    class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                >
                    Harga beli (Rp) <span class="text-red-500">*</span>
                </label>
                <input
                    v-model.number="buyPrice"
                    type="number"
                    min="0"
                    required
                    placeholder="Rp 0"
                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3 text-sm tabular-nums focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                />
            </div>

            <div>
                <label
                    class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                >
                    Harga jual (Rp) <span class="text-red-500">*</span>
                </label>
                <input
                    v-model.number="sellPrice"
                    type="number"
                    min="0"
                    required
                    placeholder="Rp 0"
                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3 text-sm tabular-nums focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                />
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3.5">
            <div>
                <label
                    class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                >
                    Stok awal <span class="text-red-500">*</span>
                </label>
                <input
                    v-model.number="stock"
                    type="number"
                    min="0"
                    required
                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3 text-sm tabular-nums focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                />
            </div>

            <div>
                <label
                    class="mb-1 block text-xs font-medium text-neutral-90 dark:text-neutral-20"
                >
                    Minimum stok <span class="text-red-500">*</span>
                </label>
                <input
                    v-model.number="minStock"
                    type="number"
                    min="0"
                    required
                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3 text-sm tabular-nums focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                />
            </div>
        </div>
    </div>
</template>
