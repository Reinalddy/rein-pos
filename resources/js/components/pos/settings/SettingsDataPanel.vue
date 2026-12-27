<script setup lang="ts">
import { Download } from '@lucide/vue';
import { toast } from 'vue-sonner';

function handleBackup() {
    toast.info('Fitur backup data akan terhubung setelah backend siap.');
}
</script>

<template>
    <div
        class="rounded-2xl border border-neutral-30 bg-neutral-10 p-5 shadow-pos-xs sm:p-6 dark:border-neutral-80 dark:bg-neutral-90"
    >
        <h2 class="mb-2 text-sm font-bold text-neutral-100 sm:text-base dark:text-neutral-10">
            Backup & Manajemen Data
        </h2>
        <p class="mb-4 text-xs text-neutral-60">
            Unduh salinan data transaksi, produk, dan pengeluaran toko Anda.
        </p>

        <button
            type="button"
            class="inline-flex h-10 items-center gap-2 rounded-xl border border-pos-primary-border bg-neutral-10 px-4 text-xs font-semibold text-pos-primary shadow-pos-xs hover:bg-pos-primary-surface/30 sm:text-sm dark:border-pos-primary dark:bg-neutral-100 dark:text-pos-secondary"
            @click="handleBackup"
        >
            <Download class="size-4" />
            <span>Ekspor Backup Data</span>
        </button>
    </div>
</template>
