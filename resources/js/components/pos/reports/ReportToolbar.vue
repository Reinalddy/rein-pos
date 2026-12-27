<script setup lang="ts">
import { Calendar, Printer } from '@lucide/vue';
import type { ReportPeriod } from '@/types/report';

const period = defineModel<ReportPeriod>({ default: 'all' });

const emit = defineEmits<{
    (e: 'print'): void;
}>();
</script>

<template>
    <div
        class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
    >
        <!-- Filter Periode -->
        <div class="relative w-full sm:w-auto">
            <Calendar
                class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-neutral-80 dark:text-neutral-40"
            />
            <select
                v-model="period"
                aria-label="Filter periode laporan"
                class="h-10 w-full appearance-none rounded-xl border border-neutral-30 bg-neutral-10 pr-9 pl-10 text-xs font-medium text-neutral-90 shadow-pos-xs focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none sm:w-44 sm:text-sm dark:border-neutral-80 dark:bg-neutral-90 dark:text-neutral-10"
            >
                <option value="all">Filter periode</option>
                <option value="7d">7 hari terakhir</option>
                <option value="30d">30 hari terakhir</option>
                <option value="month">Bulan ini</option>
            </select>
        </div>

        <!-- Cetak Laporan -->
        <button
            type="button"
            class="inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-pos-primary-border bg-neutral-10 px-4 text-xs font-semibold text-pos-primary shadow-pos-xs transition-colors hover:bg-pos-primary-surface/30 sm:text-sm dark:border-pos-primary dark:bg-neutral-90 dark:text-pos-secondary dark:hover:bg-pos-primary/20"
            @click="emit('print')"
        >
            <Printer class="size-4" />
            <span>Cetak Laporan</span>
        </button>
    </div>
</template>
