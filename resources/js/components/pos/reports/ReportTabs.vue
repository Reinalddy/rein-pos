<script setup lang="ts">
import type { ReportTab } from '@/types/report';

const activeTab = defineModel<ReportTab>({ default: 'pendapatan' });

const tabs: Array<{ id: ReportTab; label: string }> = [
    { id: 'pendapatan', label: 'Pendapatan' },
    { id: 'pengeluaran', label: 'Pengeluaran' },
    { id: 'perbandingan', label: 'Perbandingan' },
];
</script>

<template>
    <div class="flex items-center gap-2 overflow-x-auto pb-1">
        <button
            v-for="tab in tabs"
            :key="tab.id"
            type="button"
            :class="[
                'shrink-0 rounded-lg px-4 py-2 text-xs font-medium transition-all sm:text-sm',
                activeTab === tab.id
                    ? 'bg-pos-primary text-neutral-10 shadow-pos-sm'
                    : 'border border-neutral-30 bg-neutral-10 text-neutral-80 shadow-pos-xs hover:border-pos-primary-border hover:text-pos-primary dark:border-neutral-80 dark:bg-neutral-90 dark:text-neutral-40 dark:hover:text-neutral-10',
            ]"
            @click="activeTab = tab.id"
        >
            {{ tab.label }}
        </button>
    </div>
</template>
