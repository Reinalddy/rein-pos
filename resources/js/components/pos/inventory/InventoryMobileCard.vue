<script setup lang="ts">
import { Pencil, Trash2 } from '@lucide/vue';
import { formatRupiah } from '@/lib/currency';
import type { InventoryItem } from '@/types/inventory';

defineProps<{
    item: InventoryItem;
}>();

const emit = defineEmits<{
    (e: 'edit', item: InventoryItem): void;
    (e: 'delete', item: InventoryItem): void;
}>();
</script>

<template>
    <article
        class="rounded-xl border border-neutral-30 bg-neutral-10 p-4 shadow-pos-xs dark:border-neutral-80 dark:bg-neutral-90"
    >
        <div class="flex items-start justify-between gap-2">
            <div class="min-w-0">
                <p class="text-[11px] font-semibold text-neutral-60">
                    {{ item.code }} • {{ item.category }} • {{ item.unit }}
                </p>
                <h3
                    class="mt-0.5 text-sm font-semibold text-neutral-100 dark:text-neutral-10"
                >
                    {{ item.name }}
                </h3>
            </div>

            <span
                :class="[
                    'shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-semibold',
                    item.status === 'Aktif'
                        ? 'bg-pos-secondary text-neutral-10'
                        : 'bg-neutral-30 text-neutral-70 dark:bg-neutral-80 dark:text-neutral-40',
                ]"
            >
                {{ item.status }}
            </span>
        </div>

        <div
            class="mt-3 grid grid-cols-2 gap-2 border-t border-neutral-30 pt-3 text-xs dark:border-neutral-80"
        >
            <div>
                <p class="text-neutral-60">Harga beli</p>
                <p class="font-semibold text-neutral-90 tabular-nums dark:text-neutral-20">
                    {{ formatRupiah(item.buyPrice) }}
                </p>
            </div>
            <div>
                <p class="text-neutral-60">Harga jual</p>
                <p class="font-semibold text-pos-primary tabular-nums dark:text-pos-secondary">
                    {{ formatRupiah(item.sellPrice) }}
                </p>
            </div>
            <div>
                <p class="text-neutral-60">Stok</p>
                <p
                    :class="[
                        'font-bold tabular-nums',
                        item.stock < item.minStock
                            ? 'text-red-600 dark:text-red-400'
                            : 'text-neutral-90 dark:text-neutral-20',
                    ]"
                >
                    {{ item.stock }}
                    <span class="font-normal text-neutral-60">
                        (Min. {{ item.minStock }})
                    </span>
                </p>
            </div>
            <div class="flex items-end justify-end gap-1.5">
                <button
                    type="button"
                    class="inline-flex size-8 items-center justify-center rounded-lg border border-neutral-30 text-pos-primary transition-colors hover:bg-pos-primary-surface/40 dark:border-neutral-80 dark:text-pos-secondary"
                    :aria-label="`Edit ${item.name}`"
                    @click="emit('edit', item)"
                >
                    <Pencil class="size-3.5" />
                </button>
                <button
                    type="button"
                    class="inline-flex size-8 items-center justify-center rounded-lg border border-neutral-30 text-red-600 transition-colors hover:bg-red-50 dark:border-neutral-80 dark:text-red-400 dark:hover:bg-red-950/30"
                    :aria-label="`Hapus ${item.name}`"
                    @click="emit('delete', item)"
                >
                    <Trash2 class="size-3.5" />
                </button>
            </div>
        </div>
    </article>
</template>
