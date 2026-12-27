<script setup lang="ts">
import { Package } from '@lucide/vue';

defineProps<{
    lowStockCount: number;
}>();
</script>

<template>
    <div
        v-if="lowStockCount > 0"
        role="alert"
        class="flex items-center gap-2.5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs font-medium text-amber-900 shadow-pos-xs sm:text-sm dark:border-amber-900/60 dark:bg-amber-950/40 dark:text-amber-200"
    >
        <Package class="size-4 shrink-0 text-amber-700 dark:text-amber-400" />
        <span>
            {{ lowStockCount }} barang memiliki stok di bawah minimum
        </span>
    </div>
</template>
