<script setup lang="ts">
import { Banknote, Receipt, ShoppingCart, Wallet } from '@lucide/vue';
import { formatRupiah } from '@/lib/currency';

defineProps<{
    totalTransactions: number;
    totalIncome: number;
    totalExpense: number;
    grossProfit: number;
}>();
</script>

<template>
    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 xl:grid-cols-4">
        <!-- Total transaksi -->
        <div
            class="flex items-center gap-3.5 rounded-xl border border-neutral-30 bg-neutral-10 p-4 shadow-pos-xs dark:border-neutral-80 dark:bg-neutral-90"
        >
            <div
                class="flex size-11 shrink-0 items-center justify-center rounded-full bg-purple-100 text-purple-600 dark:bg-purple-950/60 dark:text-purple-400"
            >
                <ShoppingCart class="size-5" />
            </div>
            <div class="min-w-0">
                <p class="truncate text-xs font-medium text-purple-600 dark:text-purple-400">
                    Total transaksi
                </p>
                <p
                    class="mt-0.5 text-lg font-bold text-purple-700 tabular-nums sm:text-xl dark:text-purple-300"
                >
                    {{ totalTransactions }}
                </p>
            </div>
        </div>

        <!-- Total pendapatan -->
        <div
            class="flex items-center gap-3.5 rounded-xl border border-neutral-30 bg-neutral-10 p-4 shadow-pos-xs dark:border-neutral-80 dark:bg-neutral-90"
        >
            <div
                class="flex size-11 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-600 dark:bg-blue-950/60 dark:text-blue-400"
            >
                <Banknote class="size-5" />
            </div>
            <div class="min-w-0">
                <p class="truncate text-xs font-medium text-blue-600 dark:text-blue-400">
                    Total pendapatan
                </p>
                <p
                    class="mt-0.5 truncate text-lg font-bold text-blue-700 tabular-nums sm:text-xl dark:text-blue-300"
                >
                    {{ formatRupiah(totalIncome) }}
                </p>
            </div>
        </div>

        <!-- Total pengeluaran -->
        <div
            class="flex items-center gap-3.5 rounded-xl border border-neutral-30 bg-neutral-10 p-4 shadow-pos-xs dark:border-neutral-80 dark:bg-neutral-90"
        >
            <div
                class="flex size-11 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600 dark:bg-red-950/60 dark:text-red-400"
            >
                <Receipt class="size-5" />
            </div>
            <div class="min-w-0">
                <p class="truncate text-xs font-medium text-red-600 dark:text-red-400">
                    Total pengeluaran
                </p>
                <p
                    class="mt-0.5 truncate text-lg font-bold text-red-600 tabular-nums sm:text-xl dark:text-red-400"
                >
                    {{ formatRupiah(totalExpense) }}
                </p>
            </div>
        </div>

        <!-- Laba kotor -->
        <div
            class="flex items-center gap-3.5 rounded-xl border border-neutral-30 bg-neutral-10 p-4 shadow-pos-xs dark:border-neutral-80 dark:bg-neutral-90"
        >
            <div
                class="flex size-11 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400"
            >
                <Wallet class="size-5" />
            </div>
            <div class="min-w-0">
                <p class="truncate text-xs font-medium text-emerald-600 dark:text-emerald-400">
                    Laba kotor
                </p>
                <p
                    class="mt-0.5 truncate text-lg font-bold text-emerald-700 tabular-nums sm:text-xl dark:text-emerald-300"
                >
                    {{ formatRupiah(grossProfit) }}
                </p>
            </div>
        </div>
    </div>
</template>
