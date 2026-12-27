<script setup lang="ts">
import { ref } from 'vue';
import { formatRupiah } from '@/lib/currency';
import type { DiscountType } from '@/types/pos';

defineProps<{
    subtotal: number;
    taxAmount: number;
    total: number;
}>();

const discountType = defineModel<DiscountType>('discountType', {
    default: 'percent',
});
const discountValue = defineModel<number>('discountValue', { default: 0 });
const taxEnabled = defineModel<boolean>('taxEnabled', { default: true });

const discountInputRef = ref<HTMLInputElement | null>(null);

function focusDiscount() {
    discountInputRef.value?.focus();
    discountInputRef.value?.select();
}

function handleDiscountInput(event: Event) {
    const target = event.target as HTMLInputElement;
    const parsed = Number(target.value);
    if (!Number.isFinite(parsed) || parsed < 0) {
        discountValue.value = 0;
        return;
    }
    if (discountType.value === 'percent' && parsed > 100) {
        discountValue.value = 100;
        return;
    }
    discountValue.value = parsed;
}

defineExpose({ focusDiscount });
</script>

<template>
    <div class="space-y-3.5 border-t border-neutral-30 pt-4 dark:border-neutral-80">
        <!-- Sub total -->
        <div class="flex items-center justify-between text-xs">
            <span class="text-neutral-70 dark:text-neutral-50">Sub total</span>
            <span class="font-semibold text-neutral-100 tabular-nums dark:text-neutral-10">
                {{ formatRupiah(subtotal) }}
            </span>
        </div>

        <!-- Diskon (F7) -->
        <div class="space-y-1.5">
            <label
                for="pos-discount-input"
                class="block text-xs font-medium text-neutral-90 dark:text-neutral-20"
            >
                Diskon (F7)
            </label>
            <div class="flex items-center gap-2">
                <select
                    v-model="discountType"
                    aria-label="Tipe diskon"
                    class="h-9 rounded-lg border border-neutral-30 bg-neutral-10 px-2.5 text-xs font-medium text-neutral-90 shadow-pos-xs focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90 dark:text-neutral-10"
                >
                    <option value="percent">%</option>
                    <option value="fixed">Rp</option>
                </select>
                <input
                    id="pos-discount-input"
                    ref="discountInputRef"
                    :value="discountValue"
                    type="number"
                    min="0"
                    :max="discountType === 'percent' ? 100 : undefined"
                    class="h-9 w-full rounded-lg border border-neutral-30 bg-neutral-10 px-3 text-xs text-neutral-100 shadow-pos-xs tabular-nums focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90 dark:text-neutral-10"
                    @input="handleDiscountInput"
                />
            </div>
        </div>

        <!-- PPN 11% -->
        <div class="flex items-center justify-between">
            <div class="space-y-1">
                <span class="block text-xs font-medium text-neutral-90 dark:text-neutral-20">
                    PPN 11%
                </span>
                <button
                    type="button"
                    role="switch"
                    :aria-checked="taxEnabled"
                    :class="[
                        'relative inline-flex h-5 w-9 shrink-0 cursor-pointer items-center rounded-full transition-colors duration-200 focus:ring-2 focus:ring-pos-primary-focus focus:outline-none',
                        taxEnabled
                            ? 'bg-pos-primary'
                            : 'bg-neutral-40 dark:bg-neutral-70',
                    ]"
                    @click="taxEnabled = !taxEnabled"
                >
                    <span
                        :class="[
                            'pointer-events-none inline-block size-3.5 rounded-full bg-neutral-10 shadow-pos-xs transition-transform duration-200',
                            taxEnabled ? 'translate-x-[18px]' : 'translate-x-1',
                        ]"
                    />
                </button>
            </div>
            <span class="text-xs font-semibold text-neutral-100 tabular-nums dark:text-neutral-10">
                {{ formatRupiah(taxAmount) }}
            </span>
        </div>

        <!-- Total Pembayaran -->
        <div class="border-t border-neutral-30 pt-3 dark:border-neutral-80">
            <p class="text-xs text-neutral-70 dark:text-neutral-50">
                Total pembayaran
            </p>
            <p
                class="mt-1 text-xl font-bold text-pos-primary tabular-nums dark:text-pos-secondary"
            >
                {{ formatRupiah(total) }}
            </p>
        </div>
    </div>
</template>
