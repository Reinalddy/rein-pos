<script setup lang="ts">
import { Minus, Plus, Trash2 } from '@lucide/vue';
import { formatRupiah } from '@/lib/currency';
import type { PosCartItem } from '@/types/pos';

defineProps<{
    item: PosCartItem;
}>();

const emit = defineEmits<{
    (e: 'increment', productId: string): void;
    (e: 'decrement', productId: string): void;
    (e: 'remove', productId: string): void;
}>();
</script>

<template>
    <div
        class="flex items-start justify-between gap-3 rounded-xl border border-neutral-30 bg-neutral-20/40 px-3 py-2.5 dark:border-neutral-80 dark:bg-neutral-90/80"
    >
        <div class="min-w-0 flex-1">
            <p
                class="text-xs leading-snug font-semibold text-neutral-100 dark:text-neutral-10"
            >
                {{ item.product.name }}
            </p>
            <p class="mt-0.5 text-[11px] text-neutral-60 tabular-nums">
                {{ formatRupiah(item.product.price) }} X {{ item.quantity }}
            </p>
            <p
                class="mt-1 text-xs font-bold text-pos-primary tabular-nums dark:text-pos-secondary"
            >
                {{ formatRupiah(item.product.price * item.quantity) }}
            </p>
        </div>

        <div class="flex shrink-0 flex-col items-center gap-2">
            <div class="flex items-center gap-2">
                <button
                    type="button"
                    class="flex size-6 items-center justify-center rounded-md text-neutral-80 transition-colors hover:bg-neutral-30 dark:text-neutral-30 dark:hover:bg-neutral-80"
                    :aria-label="`Kurangi ${item.product.name}`"
                    @click="emit('decrement', item.product.id)"
                >
                    <Minus class="size-3.5" />
                </button>
                <span
                    class="min-w-4 text-center text-xs font-semibold text-neutral-100 tabular-nums dark:text-neutral-10"
                >
                    {{ item.quantity }}
                </span>
                <button
                    type="button"
                    :disabled="item.quantity >= item.product.stock"
                    class="flex size-6 items-center justify-center rounded-md text-neutral-80 transition-colors hover:bg-neutral-30 disabled:cursor-not-allowed disabled:opacity-40 dark:text-neutral-30 dark:hover:bg-neutral-80"
                    :aria-label="`Tambah ${item.product.name}`"
                    @click="emit('increment', item.product.id)"
                >
                    <Plus class="size-3.5" />
                </button>
            </div>

            <button
                type="button"
                class="rounded-md p-1 text-red-500 transition-colors hover:bg-red-50 hover:text-red-600 dark:text-red-400 dark:hover:bg-red-950/30"
                :aria-label="`Hapus ${item.product.name}`"
                @click="emit('remove', item.product.id)"
            >
                <Trash2 class="size-3.5" />
            </button>
        </div>
    </div>
</template>
