<script setup lang="ts">
import { PackageSearch } from '@lucide/vue';
import PosProductCard from '@/components/pos/kasir/PosProductCard.vue';
import type { PosProduct } from '@/types/pos';

defineProps<{
    products: PosProduct[];
    cartQuantities: Record<string, number>;
}>();

const emit = defineEmits<{
    (e: 'add', product: PosProduct): void;
}>();
</script>

<template>
    <div
        v-if="products.length === 0"
        class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-neutral-40 bg-neutral-10 px-6 py-16 text-center dark:border-neutral-80 dark:bg-neutral-90"
    >
        <PackageSearch class="mb-3 size-10 text-neutral-50" />
        <p class="text-sm font-semibold text-neutral-90 dark:text-neutral-20">
            Produk tidak ditemukan
        </p>
        <p class="mt-1 text-xs text-neutral-60">
            Coba ubah kata kunci pencarian atau pilih kategori lain.
        </p>
    </div>

    <div
        v-else
        class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3 2xl:grid-cols-4"
    >
        <PosProductCard
            v-for="product in products"
            :key="product.id"
            :product="product"
            :in-cart-qty="cartQuantities[product.id] ?? 0"
            @add="(p) => emit('add', p)"
        />
    </div>
</template>
