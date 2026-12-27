<script setup lang="ts">
import { Eye, Printer } from '@lucide/vue';
import { formatRupiah } from '@/lib/currency';
import type { TransactionRecord } from '@/types/transaction';

defineProps<{
    transaction: TransactionRecord;
}>();

const emit = defineEmits<{
    (e: 'view', transaction: TransactionRecord): void;
    (e: 'print', transaction: TransactionRecord): void;
}>();
</script>

<template>
    <article
        class="rounded-xl border border-neutral-30 bg-neutral-10 p-4 shadow-pos-xs dark:border-neutral-80 dark:bg-neutral-90"
    >
        <div class="flex items-start justify-between gap-2">
            <div class="min-w-0">
                <p class="text-xs font-bold text-neutral-100 dark:text-neutral-10">
                    {{ transaction.code }}
                </p>
                <p class="mt-0.5 text-[11px] text-neutral-60">
                    {{ transaction.dateTime }} • {{ transaction.cashier }}
                </p>
            </div>

            <span
                :class="[
                    'shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-semibold',
                    transaction.status === 'Lunas'
                        ? 'bg-pos-secondary text-neutral-10'
                        : 'bg-red-100 text-red-700 dark:bg-red-950/50 dark:text-red-400',
                ]"
            >
                {{ transaction.status }}
            </span>
        </div>

        <div
            class="mt-3 grid grid-cols-2 gap-2 border-t border-neutral-30 pt-3 text-xs dark:border-neutral-80"
        >
            <div>
                <p class="text-neutral-60">Total pembayaran</p>
                <p class="font-bold text-pos-primary tabular-nums dark:text-pos-secondary">
                    {{ formatRupiah(transaction.totalPayment) }}
                </p>
            </div>
            <div>
                <p class="text-neutral-60">Metode & Item</p>
                <p class="font-medium text-neutral-90 dark:text-neutral-20">
                    {{ transaction.paymentMethod }} • {{ transaction.totalItems }} item
                </p>
            </div>
        </div>

        <div class="mt-3 flex items-center justify-end gap-2 border-t border-neutral-30 pt-3 dark:border-neutral-80">
            <button
                type="button"
                class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-neutral-30 px-3 text-xs font-medium text-pos-primary hover:bg-pos-primary-surface/40 dark:border-neutral-80 dark:text-pos-secondary"
                @click="emit('view', transaction)"
            >
                <Eye class="size-3.5" />
                <span>Detail</span>
            </button>
            <button
                type="button"
                class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-neutral-30 px-3 text-xs font-medium text-pos-primary hover:bg-pos-primary-surface/40 dark:border-neutral-80 dark:text-pos-secondary"
                @click="emit('print', transaction)"
            >
                <Printer class="size-3.5" />
                <span>Cetak</span>
            </button>
        </div>
    </article>
</template>
