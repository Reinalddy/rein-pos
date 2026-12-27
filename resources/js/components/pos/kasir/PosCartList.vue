<script setup lang="ts">
import { ShoppingCart } from '@lucide/vue';
import PosCartItemRow from '@/components/pos/kasir/PosCartItem.vue';
import type { PosCartItem } from '@/types/pos';

defineProps<{
    items: PosCartItem[];
}>();

const emit = defineEmits<{
    (e: 'increment', productId: string): void;
    (e: 'decrement', productId: string): void;
    (e: 'remove', productId: string): void;
}>();
</script>

<template>
    <div>
        <div class="mb-2.5 flex items-center justify-between">
            <h3 class="text-xs font-semibold text-neutral-90 dark:text-neutral-20">
                Item Dipilih
            </h3>
        </div>

        <!-- Empty State -->
        <div
            v-if="items.length === 0"
            class="flex flex-col items-center justify-center rounded-xl border border-neutral-30 bg-neutral-20/70 px-4 py-8 text-center dark:border-neutral-80 dark:bg-neutral-90"
        >
            <ShoppingCart class="mb-2 size-7 text-neutral-50" />
            <p class="text-xs font-medium text-neutral-60">
                Keranjang masih kosong
            </p>
        </div>

        <!-- Cart Items -->
        <div v-else class="max-h-56 space-y-2 overflow-y-auto pr-1">
            <PosCartItemRow
                v-for="item in items"
                :key="item.product.id"
                :item="item"
                @increment="(id) => emit('increment', id)"
                @decrement="(id) => emit('decrement', id)"
                @remove="(id) => emit('remove', id)"
            />
        </div>
    </div>
</template>
