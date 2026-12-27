<script setup lang="ts">
import { Plus, Printer } from '@lucide/vue';

const emit = defineEmits<{
    (e: 'print'): void;
    (e: 'add'): void;
}>();
</script>

<template>
    <div class="flex flex-wrap items-center justify-end gap-2.5">
        <button
            type="button"
            class="inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-pos-primary-border bg-neutral-10 px-4 text-xs font-semibold text-pos-primary shadow-pos-xs transition-colors hover:bg-pos-primary-surface/30 sm:text-sm dark:border-pos-primary dark:bg-neutral-90 dark:text-pos-secondary dark:hover:bg-pos-primary/20"
            @click="emit('print')"
        >
            <Printer class="size-4" />
            <span>Cetak Pengeluaran</span>
        </button>

        <button
            type="button"
            class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-pos-primary px-4 text-xs font-semibold text-neutral-10 shadow-pos-sm transition-colors hover:bg-pos-primary-hover active:bg-pos-primary-pressed sm:text-sm"
            @click="emit('add')"
        >
            <Plus class="size-4" />
            <span>Tambah Pengeluaran</span>
        </button>
    </div>
</template>
