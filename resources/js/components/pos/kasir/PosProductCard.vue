<script setup lang="ts">
import { Plus } from '@lucide/vue';
import { computed } from 'vue';
import { formatRupiah } from '@/lib/currency';
import type { PosProduct } from '@/types/pos';

const props = defineProps<{
    product: PosProduct;
    inCartQty?: number;
}>();

const emit = defineEmits<{
    (e: 'add', product: PosProduct): void;
}>();

const isLowStock = computed(() => props.product.stock <= 5);
const isOutOfStock = computed(() => props.product.stock <= 0);
const isMaxReached = computed(
    () => (props.inCartQty ?? 0) >= props.product.stock,
);
</script>

<template>
    <article
        class="group flex flex-col overflow-hidden rounded-2xl border border-neutral-30 bg-neutral-10 shadow-pos-sm transition-all duration-150 hover:border-pos-primary-border hover:shadow-pos-md dark:border-neutral-80 dark:bg-neutral-90"
    >
        <!-- Product Image -->
        <div class="relative aspect-[4/3] w-full overflow-hidden bg-neutral-20 dark:bg-neutral-80">
            <img
                :src="product.image"
                :alt="product.name"
                loading="lazy"
                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
            />
            <span
                class="absolute top-2.5 right-2.5 rounded-full bg-pos-secondary px-2.5 py-0.5 text-[11px] font-semibold text-neutral-10 shadow-pos-xs"
            >
                {{ product.category }}
            </span>
            <span
                v-if="inCartQty && inCartQty > 0"
                class="absolute top-2.5 left-2.5 flex min-w-6 items-center justify-center rounded-full bg-pos-primary px-2 py-0.5 text-[11px] font-bold text-neutral-10 shadow-pos-sm"
            >
                {{ inCartQty }}x
            </span>
        </div>

        <!-- Product Info -->
        <div class="flex flex-1 flex-col justify-between p-3.5">
            <div class="mb-3">
                <h3
                    class="line-clamp-2 text-sm leading-snug font-semibold text-neutral-100 dark:text-neutral-10"
                >
                    {{ product.name }}
                </h3>
                <p class="mt-1 text-xs text-neutral-60">
                    {{ product.sku }}
                </p>
            </div>

            <div class="flex items-end justify-between gap-2">
                <div class="min-w-0">
                    <p
                        class="truncate text-sm font-bold text-pos-primary sm:text-base dark:text-pos-secondary"
                    >
                        {{ formatRupiah(product.price) }}
                    </p>
                    <p
                        :class="[
                            'mt-0.5 text-xs font-medium',
                            isLowStock
                                ? 'text-red-600 dark:text-red-400'
                                : 'text-neutral-60',
                        ]"
                    >
                        Stok: {{ product.stock }}
                    </p>
                </div>

                <button
                    type="button"
                    :disabled="isOutOfStock || isMaxReached"
                    class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-pos-primary text-neutral-10 shadow-pos-sm transition-colors hover:bg-pos-primary-hover active:bg-pos-primary-pressed disabled:cursor-not-allowed disabled:bg-neutral-40 disabled:text-neutral-60 dark:disabled:bg-neutral-80"
                    :aria-label="`Tambah ${product.name} ke keranjang`"
                    @click="emit('add', product)"
                >
                    <Plus class="size-5" />
                </button>
            </div>
        </div>
    </article>
</template>
