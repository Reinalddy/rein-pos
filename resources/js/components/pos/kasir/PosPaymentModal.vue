<script setup lang="ts">
import { Banknote, CreditCard, Printer, QrCode, X } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import { formatRupiah } from '@/lib/currency';
import type { PaymentMethod } from '@/types/pos';

const props = defineProps<{
    open: boolean;
    total: number;
}>();

const paymentMethod = defineModel<PaymentMethod>('paymentMethod', {
    default: 'tunai',
});

const emit = defineEmits<{
    (e: 'close'): void;
    (
        e: 'confirm',
        payload: {
            method: PaymentMethod;
            paidAmount: number;
            change: number;
            printReceipt: boolean;
        },
    ): void;
}>();

const paidAmount = ref(0);

const quickAmounts = [50000, 100000, 150000, 200000];

const methods: Array<{
    id: PaymentMethod;
    label: string;
    icon: typeof Banknote;
}> = [
    { id: 'tunai', label: 'Tunai', icon: Banknote },
    { id: 'qris', label: 'QRIS', icon: QrCode },
    { id: 'debit', label: 'Debit', icon: CreditCard },
];

watch(
    () => props.open,
    (isOpen) => {
        if (isOpen) {
            paidAmount.value =
                paymentMethod.value === 'tunai'
                    ? Math.ceil(props.total / 10000) * 10000 || props.total
                    : props.total;
        }
    },
);

watch(paymentMethod, (method) => {
    if (method !== 'tunai') {
        paidAmount.value = props.total;
    }
});

const changeAmount = computed(() => Math.max(0, paidAmount.value - props.total));
const isSufficient = computed(() => paidAmount.value >= props.total);

function handlePaidInput(event: Event) {
    const raw = (event.target as HTMLInputElement).value.replace(/\D/g, '');
    paidAmount.value = raw ? Number(raw) : 0;
}

function submitPayment(printReceipt: boolean) {
    if (!isSufficient.value) return;
    emit('confirm', {
        method: paymentMethod.value,
        paidAmount: paidAmount.value,
        change: changeAmount.value,
        printReceipt,
    });
}
</script>

<template>
    <Transition
        enter-active-class="transition-opacity duration-150"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition-opacity duration-150"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div
            v-if="open"
            class="fixed inset-0 z-50 flex items-center justify-center bg-neutral-100/50 p-4 backdrop-blur-[1px]"
            @click.self="emit('close')"
        >
            <div
                class="w-full max-w-md rounded-2xl border border-neutral-30 bg-neutral-10 shadow-pos-lg dark:border-neutral-80 dark:bg-neutral-100"
            >
                <!-- Header -->
                <div
                    class="flex items-center justify-between border-b border-neutral-30 px-5 py-4 dark:border-neutral-80"
                >
                    <h2
                        class="text-base font-bold text-neutral-100 dark:text-neutral-10"
                    >
                        Pembayaran
                    </h2>
                    <button
                        type="button"
                        class="flex size-8 items-center justify-center rounded-lg text-neutral-70 transition-colors hover:bg-neutral-20 dark:text-neutral-40 dark:hover:bg-neutral-90"
                        aria-label="Tutup modal pembayaran"
                        @click="emit('close')"
                    >
                        <X class="size-4" />
                    </button>
                </div>

                <!-- Body -->
                <div class="space-y-4 p-5">
                    <p class="text-xs text-neutral-70 dark:text-neutral-40">
                        Silakan pilih metode pembayaran dan masukkan jumlah yang
                        dibayarkan
                    </p>

                    <!-- Total Box -->
                    <div
                        class="flex items-center justify-between rounded-xl bg-pos-primary-surface/35 px-4 py-3.5 dark:bg-pos-primary/20"
                    >
                        <span
                            class="text-xs font-medium text-neutral-80 dark:text-neutral-30"
                        >
                            Total yang harus dibayar:
                        </span>
                        <span
                            class="text-lg font-bold text-pos-primary tabular-nums dark:text-pos-secondary"
                        >
                            {{ formatRupiah(total) }}
                        </span>
                    </div>

                    <!-- Metode pembayaran -->
                    <div class="space-y-1.5">
                        <p
                            class="text-xs font-medium text-neutral-90 dark:text-neutral-20"
                        >
                            Metode pembayaran
                        </p>
                        <div class="grid grid-cols-3 gap-2.5">
                            <button
                                v-for="method in methods"
                                :key="method.id"
                                type="button"
                                :class="[
                                    'flex h-11 items-center justify-center gap-2 rounded-xl border text-xs font-semibold transition-all',
                                    paymentMethod === method.id
                                        ? 'border-pos-primary bg-neutral-10 text-pos-primary shadow-pos-xs dark:bg-neutral-90 dark:text-pos-secondary'
                                        : 'border-neutral-30 bg-neutral-10 text-neutral-80 hover:border-pos-primary-border dark:border-neutral-80 dark:bg-neutral-90 dark:text-neutral-40',
                                ]"
                                @click="paymentMethod = method.id"
                            >
                                <component
                                    :is="method.icon"
                                    class="size-4 shrink-0"
                                />
                                <span>{{ method.label }}</span>
                            </button>
                        </div>
                    </div>

                    <!-- Jumlah bayar -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <label
                                for="pos-paid-amount"
                                class="text-xs font-medium text-neutral-90 dark:text-neutral-20"
                            >
                                Jumlah bayar
                            </label>
                            <span
                                v-if="isSufficient && paidAmount > total"
                                class="text-xs font-semibold text-emerald-600 tabular-nums dark:text-emerald-400"
                            >
                                Kembalian: {{ formatRupiah(changeAmount) }}
                            </span>
                            <span
                                v-else-if="!isSufficient"
                                class="text-xs font-medium text-red-600 dark:text-red-400"
                            >
                                Nominal kurang
                            </span>
                        </div>

                        <input
                            id="pos-paid-amount"
                            :value="formatRupiah(paidAmount)"
                            type="text"
                            inputmode="numeric"
                            class="h-11 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3.5 text-sm font-semibold text-neutral-100 shadow-pos-xs tabular-nums focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90 dark:text-neutral-10"
                            @input="handlePaidInput"
                        />

                        <!-- Quick Preset Amounts -->
                        <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                            <button
                                v-for="amount in quickAmounts"
                                :key="amount"
                                type="button"
                                class="h-9 rounded-lg border border-neutral-30 bg-neutral-10 text-xs font-medium text-neutral-80 tabular-nums transition-colors hover:border-pos-primary hover:text-pos-primary dark:border-neutral-80 dark:bg-neutral-90 dark:text-neutral-30"
                                @click="paidAmount = amount"
                            >
                                {{ formatRupiah(amount) }}
                            </button>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="grid grid-cols-1 gap-2.5 pt-2 sm:grid-cols-2">
                        <button
                            type="button"
                            :disabled="!isSufficient"
                            class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-pos-primary px-4 text-xs font-semibold text-neutral-10 shadow-pos-sm transition-colors hover:bg-pos-primary-hover disabled:cursor-not-allowed disabled:bg-neutral-40 dark:disabled:bg-neutral-80"
                            @click="submitPayment(true)"
                        >
                            <Printer class="size-4" />
                            <span>Simpan & Cetak resi</span>
                        </button>

                        <button
                            type="button"
                            :disabled="!isSufficient"
                            class="inline-flex h-10 items-center justify-center rounded-xl border border-pos-primary-border bg-neutral-10 px-4 text-xs font-semibold text-pos-primary transition-colors hover:bg-pos-primary-surface/30 disabled:cursor-not-allowed disabled:opacity-50 dark:border-pos-primary dark:bg-neutral-90 dark:text-pos-secondary"
                            @click="submitPayment(false)"
                        >
                            Simpan tanpa cetak resi
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </Transition>
</template>
