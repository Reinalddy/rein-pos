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
        class="flex items-start justify-between gap-2.5 rounded-xl border border-neutral-30 bg-neutral-20/50 p-2.5 dark:border-neutral-80 dark:bg-neutral-90/80"
    >
        <div class="min-w-0 flex-1">
            <p class="truncate text-xs font-semibold text-neutral-100 dark:text-neutral-10">
                {{ item.product.name }}
            </p>
            <p class="mt-0.5 text-[11px] text-neutral-70 dark:text-neutral-50">
                {{ formatRupiah(item.product.price) }}
            </p>
            <p class="mt-1 text-xs font-bold text-pos-primary dark:text-pos-secondary">
                {{ formatRupiah(item.product.price * item.quantity) }}
            </p>
        </div>

        <div class="flex shrink-0 flex-col items-end gap-2">
            <button
                type="button"
                class="rounded-md p-1 text-neutral-60 transition-colors hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-950/30 dark:hover:text-red-400"
                :aria-label="`Hapus ${item.product.name}`"
                @click="emit('remove', item.product.id)"
            >
                <Trash2 class="size-3.5" />
            </button>

            <div class="flex items-center gap-1.5">
                <button
                    type="button"
                    class="flex size-6 items-center justify-center rounded-md border border-neutral-30 bg-neutral-10 text-neutral-80 transition-colors hover:bg-neutral-20 dark:border-neutral-80 dark:bg-neutral-100 dark:text-neutral-30"
                    :aria-label="`Kurangi ${item.product.name}`"
                    @click="emit('decrement', item.product.id)"
                >
                    <Minus class="size-3" />
                </button>
                <span
                    class="min-w-5 text-center text-xs font-semibold text-neutral-100 tabular-nums dark:text-neutral-10"
                >
                    {{ item.quantity }}
                </span>
                <button
                    type="button"
                    :disabled="item.quantity >= item.product.stock"
                    class="flex size-6 items-center justify-center rounded-md bg-pos-primary text-neutral-10 transition-colors hover:bg-pos-primary-hover disabled:cursor-not-allowed disabled:bg-neutral-40 dark:disabled:bg-neutral-80"
                    :aria-label="`Tambah ${item.product.name}`"
                    @click="emit('increment', item.product.id)"
                >
                    <Plus class="size-3" />
                </button>
            </div>
        </div>
    </div>
</template>
