<script setup lang="ts">
import { Printer, X } from '@lucide/vue';
import { computed } from 'vue';
import { formatRupiah } from '@/lib/currency';
import type { TransactionRecord } from '@/types/transaction';

const props = defineProps<{
    transaction: TransactionRecord | null;
}>();

const emit = defineEmits<{
    (e: 'close'): void;
    (e: 'print', transaction: TransactionRecord): void;
}>();

const grandTotal = computed(() => {
    if (!props.transaction) return 0;
    return props.transaction.subtotal + props.transaction.taxAmount;
});

const changeAmount = computed(() => {
    if (!props.transaction) return 0;
    return Math.max(0, props.transaction.paidAmount - grandTotal.value);
});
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
            v-if="transaction"
            class="fixed inset-0 z-50 flex items-center justify-center bg-neutral-100/50 p-4 backdrop-blur-[1px]"
            @click.self="emit('close')"
        >
            <div
                class="flex max-h-[90dvh] w-full max-w-md flex-col rounded-2xl border border-neutral-30 bg-neutral-10 shadow-pos-lg dark:border-neutral-80 dark:bg-neutral-100"
            >
                <!-- Header -->
                <div
                    class="flex shrink-0 items-center justify-between border-b border-neutral-30 px-5 py-4 dark:border-neutral-80"
                >
                    <h2
                        class="text-base font-bold text-neutral-100 dark:text-neutral-10"
                    >
                        Detail Transaksi
                    </h2>
                    <button
                        type="button"
                        class="flex size-8 items-center justify-center rounded-lg text-neutral-70 hover:bg-neutral-20 dark:hover:bg-neutral-90"
                        aria-label="Tutup detail transaksi"
                        @click="emit('close')"
                    >
                        <X class="size-4" />
                    </button>
                </div>

                <!-- Scrollable Content -->
                <div class="flex-1 space-y-4 overflow-y-auto p-5 text-xs">
                    <!-- Info Box -->
                    <div
                        class="grid grid-cols-2 gap-3 rounded-xl bg-pos-primary-surface/35 p-3.5 dark:bg-pos-primary/20"
                    >
                        <div>
                            <p class="text-[11px] text-neutral-70 dark:text-neutral-40">
                                No. Transaksi
                            </p>
                            <p
                                class="mt-0.5 font-semibold text-neutral-100 dark:text-neutral-10"
                            >
                                {{ transaction.code }}
                            </p>
                        </div>
                        <div>
                            <p class="text-[11px] text-neutral-70 dark:text-neutral-40">
                                Tanggal/Jam
                            </p>
                            <p
                                class="mt-0.5 font-semibold text-neutral-100 tabular-nums dark:text-neutral-10"
                            >
                                {{ transaction.dateTime }}
                            </p>
                        </div>
                        <div>
                            <p class="text-[11px] text-neutral-70 dark:text-neutral-40">
                                Kasir
                            </p>
                            <p
                                class="mt-0.5 font-semibold text-neutral-100 dark:text-neutral-10"
                            >
                                {{ transaction.cashier }}
                            </p>
                        </div>
                        <div>
                            <p class="text-[11px] text-neutral-70 dark:text-neutral-40">
                                Status
                            </p>
                            <span
                                class="mt-0.5 inline-flex rounded-full bg-pos-secondary px-2.5 py-0.5 text-[11px] font-semibold text-neutral-10"
                            >
                                {{ transaction.status }}
                            </span>
                        </div>
                    </div>

                    <!-- Item Transaksi -->
                    <div>
                        <p
                            class="mb-2 font-semibold text-neutral-100 dark:text-neutral-10"
                        >
                            Item Transaksi
                        </p>
                        <div class="space-y-2">
                            <div
                                v-for="(item, idx) in transaction.items"
                                :key="idx"
                                class="flex items-center justify-between gap-3 rounded-xl border border-neutral-30 bg-neutral-20/40 px-3.5 py-2.5 dark:border-neutral-80 dark:bg-neutral-90"
                            >
                                <div class="min-w-0">
                                    <p
                                        class="truncate font-semibold text-neutral-100 dark:text-neutral-10"
                                    >
                                        {{ item.name }}
                                    </p>
                                    <p
                                        class="mt-0.5 text-[11px] text-neutral-60 tabular-nums"
                                    >
                                        {{ formatRupiah(item.price) }} X
                                        {{ item.qty }}
                                    </p>
                                </div>
                                <p
                                    class="shrink-0 font-bold text-pos-primary tabular-nums dark:text-pos-secondary"
                                >
                                    {{ formatRupiah(item.qty * item.price) }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Totals -->
                    <div
                        class="space-y-2 border-t border-neutral-30 pt-3 dark:border-neutral-80"
                    >
                        <div class="flex items-center justify-between">
                            <span class="text-neutral-70 dark:text-neutral-40">
                                Sub total
                            </span>
                            <span
                                class="font-semibold text-neutral-100 tabular-nums dark:text-neutral-10"
                            >
                                {{ formatRupiah(transaction.subtotal) }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-neutral-70 dark:text-neutral-40">
                                PPN 11%
                            </span>
                            <span
                                class="font-semibold text-neutral-100 tabular-nums dark:text-neutral-10"
                            >
                                {{ formatRupiah(transaction.taxAmount) }}
                            </span>
                        </div>
                        <div
                            class="flex items-center justify-between border-t border-neutral-30 pt-2.5 dark:border-neutral-80"
                        >
                            <span class="text-neutral-70 dark:text-neutral-40">
                                Total pembayaran
                            </span>
                            <span
                                class="text-base font-bold text-pos-primary tabular-nums dark:text-pos-secondary"
                            >
                                {{ formatRupiah(grandTotal) }}
                            </span>
                        </div>
                    </div>

                    <!-- Pembayaran -->
                    <div
                        class="space-y-1.5 border-t border-neutral-30 pt-3 dark:border-neutral-80"
                    >
                        <p
                            class="font-semibold text-neutral-100 dark:text-neutral-10"
                        >
                            Pembayaran
                        </p>
                        <div class="flex items-center justify-between">
                            <span class="text-neutral-70 dark:text-neutral-40">
                                {{ transaction.paymentMethod }}
                            </span>
                            <span
                                class="font-semibold text-neutral-100 tabular-nums dark:text-neutral-10"
                            >
                                {{ formatRupiah(transaction.paidAmount) }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-neutral-70 dark:text-neutral-40">
                                Kembalian
                            </span>
                            <span
                                class="font-semibold text-emerald-600 tabular-nums dark:text-emerald-400"
                            >
                                {{ formatRupiah(changeAmount) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div
                    class="grid shrink-0 grid-cols-2 gap-3 border-t border-neutral-30 px-5 py-4 dark:border-neutral-80"
                >
                    <button
                        type="button"
                        class="h-10 rounded-xl border border-pos-primary-border bg-neutral-10 text-xs font-semibold text-pos-primary transition-colors hover:bg-pos-primary-surface/30 dark:border-pos-primary dark:bg-neutral-90 dark:text-pos-secondary"
                        @click="emit('close')"
                    >
                        Tutup
                    </button>
                    <button
                        type="button"
                        class="inline-flex h-10 items-center justify-center gap-1.5 rounded-xl bg-pos-primary px-4 text-xs font-semibold text-neutral-10 shadow-pos-sm transition-colors hover:bg-pos-primary-hover"
                        @click="emit('print', transaction)"
                    >
                        <Printer class="size-3.5" />
                        <span>Cetak ulang</span>
                    </button>
                </div>
            </div>
        </div>
    </Transition>
</template>
