<script setup lang="ts">
import { Trash2, X } from '@lucide/vue';
import { computed, ref } from 'vue';
import PosCartList from '@/components/pos/kasir/PosCartList.vue';
import PosPaymentMethods from '@/components/pos/kasir/PosPaymentMethods.vue';
import PosPaymentTotals from '@/components/pos/kasir/PosPaymentTotals.vue';
import type { DiscountType, PaymentMethod, PosCartItem } from '@/types/pos';

const props = withDefaults(
    defineProps<{
        items: PosCartItem[];
        subtotal: number;
        taxAmount: number;
        total: number;
        mobileOpen?: boolean;
    }>(),
    {
        mobileOpen: false,
    },
);

const discountType = defineModel<DiscountType>('discountType', {
    default: 'percent',
});
const discountValue = defineModel<number>('discountValue', { default: 0 });
const taxEnabled = defineModel<boolean>('taxEnabled', { default: true });
const paymentMethod = defineModel<PaymentMethod>('paymentMethod', {
    default: 'tunai',
});

const emit = defineEmits<{
    (e: 'increment', productId: string): void;
    (e: 'decrement', productId: string): void;
    (e: 'remove', productId: string): void;
    (e: 'clear-cart'): void;
    (e: 'checkout'): void;
    (e: 'close-mobile'): void;
}>();

const totalsRef = ref<InstanceType<typeof PosPaymentTotals> | null>(null);
const isCartEmpty = computed(() => props.items.length === 0);

function focusDiscount() {
    totalsRef.value?.focusDiscount();
}

defineExpose({ focusDiscount });
</script>

<template>
    <!-- Mobile/Tablet Backdrop -->
    <Transition
        enter-active-class="transition-opacity duration-200 ease-out"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition-opacity duration-150 ease-in"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div
            v-if="mobileOpen"
            class="fixed inset-0 z-40 bg-neutral-100/40 backdrop-blur-[1px] xl:hidden"
            @click="emit('close-mobile')"
        />
    </Transition>

    <!-- Summary Panel -->
    <aside
        :class="[
            'fixed inset-y-0 right-0 z-50 flex w-full max-w-[360px] flex-col border-l border-neutral-30 bg-neutral-10 transition-transform duration-200 ease-in-out dark:border-neutral-80 dark:bg-neutral-100',
            'xl:static xl:z-auto xl:w-[340px] xl:max-w-none xl:shrink-0 xl:translate-x-0 2xl:w-[380px]',
            mobileOpen ? 'translate-x-0 shadow-pos-lg' : 'translate-x-full',
        ]"
    >
        <!-- Header -->
        <div
            class="flex shrink-0 items-center justify-between border-b border-neutral-30 px-5 py-4 dark:border-neutral-80"
        >
            <h2 class="text-base font-bold text-neutral-100 dark:text-neutral-10">
                Ringkasan Pembayaran
            </h2>
            <div class="flex items-center gap-2">
                <span
                    v-if="!isCartEmpty"
                    class="rounded-full bg-pos-primary-surface/60 px-2.5 py-0.5 text-[11px] font-semibold text-pos-primary dark:bg-pos-primary/30 dark:text-pos-secondary"
                >
                    {{ items.length }} Item
                </span>
                <button
                    type="button"
                    class="flex size-8 items-center justify-center rounded-lg text-neutral-70 transition-colors hover:bg-neutral-20 xl:hidden dark:text-neutral-50 dark:hover:bg-neutral-90"
                    aria-label="Tutup ringkasan pembayaran"
                    @click="emit('close-mobile')"
                >
                    <X class="size-5" />
                </button>
            </div>
        </div>

        <!-- Scrollable Body -->
        <div class="flex-1 space-y-4 overflow-y-auto px-5 py-4">
            <PosCartList
                :items="items"
                @increment="(id) => emit('increment', id)"
                @decrement="(id) => emit('decrement', id)"
                @remove="(id) => emit('remove', id)"
            />

            <PosPaymentTotals
                ref="totalsRef"
                v-model:discount-type="discountType"
                v-model:discount-value="discountValue"
                v-model:tax-enabled="taxEnabled"
                :subtotal="subtotal"
                :tax-amount="taxAmount"
                :total="total"
            />

            <PosPaymentMethods v-model="paymentMethod" />
        </div>

        <!-- Footer Actions -->
        <div
            class="shrink-0 space-y-2.5 border-t border-neutral-30 px-5 py-4 dark:border-neutral-80"
        >
            <button
                type="button"
                :disabled="isCartEmpty"
                class="flex h-11 w-full items-center justify-center rounded-xl bg-pos-primary text-sm font-semibold text-neutral-10 shadow-pos-sm transition-colors hover:bg-pos-primary-hover active:bg-pos-primary-pressed disabled:cursor-not-allowed disabled:bg-neutral-40 disabled:text-neutral-70 dark:disabled:bg-neutral-80 dark:disabled:text-neutral-60"
                @click="emit('checkout')"
            >
                Bayar (F9)
            </button>

            <button
                type="button"
                :disabled="isCartEmpty"
                :class="[
                    'flex h-10 w-full items-center justify-center gap-2 rounded-xl border text-xs font-medium transition-colors disabled:cursor-not-allowed disabled:opacity-50',
                    isCartEmpty
                        ? 'border-neutral-30 bg-neutral-10 text-neutral-70 dark:border-neutral-80 dark:bg-neutral-90 dark:text-neutral-40'
                        : 'border-red-500 bg-neutral-10 text-red-600 hover:bg-red-50 dark:border-red-500/70 dark:bg-neutral-90 dark:text-red-400 dark:hover:bg-red-950/30',
                ]"
                @click="emit('clear-cart')"
            >
                <Trash2 class="size-3.5" />
                <span>Hapus keranjang</span>
            </button>
        </div>
    </aside>
</template>
