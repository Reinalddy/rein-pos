<script setup lang="ts">
import { Printer, X } from '@lucide/vue';
import { formatRupiah } from '@/lib/currency';
import type { TransactionRecord } from '@/types/transaction';

defineProps<{
    transaction: TransactionRecord | null;
}>();

const emit = defineEmits<{
    (e: 'close'): void;
    (e: 'print', transaction: TransactionRecord): void;
}>();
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
                class="w-full max-w-md rounded-2xl border border-neutral-30 bg-neutral-10 shadow-pos-lg dark:border-neutral-80 dark:bg-neutral-100"
            >
                <div
                    class="flex items-center justify-between border-b border-neutral-30 px-5 py-4 dark:border-neutral-80"
                >
                    <div>
                        <h2 class="text-base font-bold text-neutral-100 dark:text-neutral-10">
                            Detail Transaksi
                        </h2>
                        <p class="text-xs text-neutral-60">
                            {{ transaction.code }}
                        </p>
                    </div>
                    <button
                        type="button"
                        class="flex size-8 items-center justify-center rounded-lg text-neutral-70 hover:bg-neutral-20 dark:hover:bg-neutral-90"
                        @click="emit('close')"
                    >
                        <X class="size-4" />
                    </button>
                </div>

                <div class="space-y-4 p-5 text-xs">
                    <div class="grid grid-cols-2 gap-2.5 rounded-xl bg-neutral-20/70 p-3 dark:bg-neutral-90">
                        <div>
                            <p class="text-neutral-60">Tanggal/Jam</p>
                            <p class="font-semibold text-neutral-100 dark:text-neutral-10">
                                {{ transaction.dateTime }}
                            </p>
                        </div>
                        <div>
                            <p class="text-neutral-60">Kasir</p>
                            <p class="font-semibold text-neutral-100 dark:text-neutral-10">
                                {{ transaction.cashier }}
                            </p>
                        </div>
                        <div>
                            <p class="text-neutral-60">Metode Bayar</p>
                            <p class="font-semibold text-neutral-100 dark:text-neutral-10">
                                {{ transaction.paymentMethod }}
                            </p>
                        </div>
                        <div>
                            <p class="text-neutral-60">Status</p>
                            <span
                                class="inline-flex rounded-full bg-pos-secondary px-2.5 py-0.5 text-[11px] font-semibold text-neutral-10"
                            >
                                {{ transaction.status }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <p class="mb-2 font-semibold text-neutral-90 dark:text-neutral-20">
                            Item Pembelian
                        </p>
                        <div class="divide-y divide-neutral-30 rounded-xl border border-neutral-30 dark:divide-neutral-80 dark:border-neutral-80">
                            <div
                                v-for="(item, idx) in transaction.items"
                                :key="idx"
                                class="flex items-center justify-between px-3 py-2.5"
                            >
                                <div>
                                    <p class="font-medium text-neutral-100 dark:text-neutral-10">
                                        {{ item.name }}
                                    </p>
                                    <p class="text-[11px] text-neutral-60">
                                        {{ item.qty }} x {{ formatRupiah(item.price) }}
                                    </p>
                                </div>
                                <p class="font-semibold text-neutral-100 tabular-nums dark:text-neutral-10">
                                    {{ formatRupiah(item.qty * item.price) }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between border-t border-neutral-30 pt-3 dark:border-neutral-80">
                        <span class="font-semibold text-neutral-80 dark:text-neutral-40">
                            Total Pembayaran
                        </span>
                        <span class="text-base font-bold text-pos-primary tabular-nums dark:text-pos-secondary">
                            {{ formatRupiah(transaction.totalPayment) }}
                        </span>
                    </div>
                </div>

                <div
                    class="flex items-center justify-end gap-2 border-t border-neutral-30 px-5 py-4 dark:border-neutral-80"
                >
                    <button
                        type="button"
                        class="h-9 rounded-xl border border-neutral-30 px-4 text-xs font-medium text-neutral-80 hover:bg-neutral-20 dark:border-neutral-80 dark:text-neutral-30 dark:hover:bg-neutral-90"
                        @click="emit('close')"
                    >
                        Tutup
                    </button>
                    <button
                        type="button"
                        class="inline-flex h-9 items-center gap-1.5 rounded-xl bg-pos-primary px-4 text-xs font-semibold text-neutral-10 shadow-pos-sm hover:bg-pos-primary-hover"
                        @click="emit('print', transaction)"
                    >
                        <Printer class="size-3.5" />
                        <span>Cetak Struk</span>
                    </button>
                </div>
            </div>
        </div>
    </Transition>
</template>
