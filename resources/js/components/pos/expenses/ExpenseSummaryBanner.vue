<script setup lang="ts">
import { formatRupiah } from '@/lib/currency';

defineProps<{
    totalAmount: number;
    count: number;
}>();
</script>

<template>
    <div
        class="flex flex-col gap-2 rounded-xl border border-red-400 bg-red-50/70 px-4 py-3.5 sm:flex-row sm:items-center sm:justify-between dark:border-red-900 dark:bg-red-950/30"
    >
        <div>
            <p class="text-xs font-medium text-red-600 dark:text-red-400">
                Total pengeluaran
            </p>
            <p
                class="mt-0.5 text-xl font-bold text-red-600 tabular-nums sm:text-2xl dark:text-red-400"
            >
                {{ formatRupiah(totalAmount) }}
            </p>
        </div>

        <p class="text-xs font-semibold text-red-600 sm:text-sm dark:text-red-400">
            {{ count }} Pengeluaran tercatat
        </p>
    </div>
</template>
