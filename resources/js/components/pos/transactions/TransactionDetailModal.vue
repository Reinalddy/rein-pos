<script setup lang="ts">
import { Printer } from '@lucide/vue';
import { computed } from 'vue';
import PosModal from '@/components/pos/ui/PosModal.vue';
import { formatRupiah } from '@/lib/currency';
import type { TransactionRecord } from '@/types/transaction';

const props = defineProps<{
    transaction: TransactionRecord | null;
}>();

const emit = defineEmits<{
    (e: 'close'): void;
    (e: 'print', transaction: TransactionRecord): void;
}>();

const grandTotal = computed(() =>
    props.transaction
        ? props.transaction.subtotal + props.transaction.taxAmount
        : 0,
);

const changeAmount = computed(() =>
    props.transaction
        ? Math.max(0, props.transaction.paidAmount - grandTotal.value)
        : 0,
);
</script>

<template>
    <PosModal
        :open="Boolean(transaction)"
        title="Detail Transaksi"
        @close="emit('close')"
    >
        <div v-if="transaction" class="space-y-4 text-xs">
            <div
                class="grid grid-cols-2 gap-3 rounded-xl bg-pos-primary-surface/35 p-3.5 dark:bg-pos-primary/20"
            >
                <div>
                    <p class="text-[11px] text-neutral-70 dark:text-neutral-40">
                        No. Transaksi
                    </p>
                    <p class="mt-0.5 font-semibold text-neutral-100 dark:text-neutral-10">
                        {{ transaction.code }}
                    </p>
                </div>
                <div>
                    <p class="text-[11px] text-neutral-70 dark:text-neutral-40">
                        Tanggal/Jam
                    </p>
                    <p class="mt-0.5 font-semibold text-neutral-100 tabular-nums dark:text-neutral-10">
                        {{ transaction.dateTime }}
                    </p>
                </div>
                <div>
                    <p class="text-[11px] text-neutral-70 dark:text-neutral-40">
                        Kasir
                    </p>
                    <p class="mt-0.5 font-semibold text-neutral-100 dark:text-neutral-10">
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

            <div>
                <p class="mb-2 font-semibold text-neutral-100 dark:text-neutral-10">
                    Item Transaksi
                </p>
                <div class="space-y-2">
                    <div
                        v-for="(item, idx) in transaction.items"
                        :key="idx"
                        class="flex items-center justify-between gap-3 rounded-xl border border-neutral-30 bg-neutral-20/40 px-3.5 py-2.5 dark:border-neutral-80 dark:bg-neutral-90"
                    >
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-neutral-100 dark:text-neutral-10">
                                {{ item.name }}
                            </p>
                            <p class="mt-0.5 text-[11px] text-neutral-60 tabular-nums">
                                {{ formatRupiah(item.price) }} X {{ item.qty }}
                            </p>
                        </div>
                        <p class="shrink-0 font-bold text-pos-primary tabular-nums dark:text-pos-secondary">
                            {{ formatRupiah(item.qty * item.price) }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-2 border-t border-neutral-30 pt-3 dark:border-neutral-80">
                <div class="flex items-center justify-between">
                    <span class="text-neutral-70 dark:text-neutral-40">Sub total</span>
                    <span class="font-semibold text-neutral-100 tabular-nums dark:text-neutral-10">
                        {{ formatRupiah(transaction.subtotal) }}
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-neutral-70 dark:text-neutral-40">PPN 11%</span>
                    <span class="font-semibold text-neutral-100 tabular-nums dark:text-neutral-10">
                        {{ formatRupiah(transaction.taxAmount) }}
                    </span>
                </div>
                <div class="flex items-center justify-between border-t border-neutral-30 pt-2.5 dark:border-neutral-80">
                    <span class="text-neutral-70 dark:text-neutral-40">Total pembayaran</span>
                    <span class="text-base font-bold text-pos-primary tabular-nums dark:text-pos-secondary">
                        {{ formatRupiah(grandTotal) }}
                    </span>
                </div>
            </div>

            <div class="space-y-1.5 border-t border-neutral-30 pt-3 dark:border-neutral-80">
                <p class="font-semibold text-neutral-100 dark:text-neutral-10">Pembayaran</p>
                <div class="flex items-center justify-between">
                    <span class="text-neutral-70 dark:text-neutral-40">{{ transaction.paymentMethod }}</span>
                    <span class="font-semibold text-neutral-100 tabular-nums dark:text-neutral-10">
                        {{ formatRupiah(transaction.paidAmount) }}
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-neutral-70 dark:text-neutral-40">Kembalian</span>
                    <span class="font-semibold text-emerald-600 tabular-nums dark:text-emerald-400">
                        {{ formatRupiah(changeAmount) }}
                    </span>
                </div>
            </div>
        </div>

        <template #footer>
            <div v-if="transaction" class="grid grid-cols-2 gap-3">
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
        </template>
    </PosModal>
</template>
