<script setup lang="ts">
import type { CategoryFilter } from '@/types/pos';

defineProps<{
    categories: CategoryFilter[];
    selected: CategoryFilter;
}>();

const emit = defineEmits<{
    (e: 'select', category: CategoryFilter): void;
}>();
</script>

<template>
    <div class="flex items-center gap-2 overflow-x-auto pb-1">
        <button
            v-for="category in categories"
            :key="category"
            type="button"
            :class="[
                'shrink-0 rounded-lg px-4 py-2 text-xs font-medium transition-all sm:text-sm',
                selected === category
                    ? 'bg-pos-primary text-neutral-10 shadow-pos-sm'
                    : 'border border-neutral-30 bg-neutral-10 text-neutral-80 shadow-pos-xs hover:border-pos-primary-border hover:text-pos-primary dark:border-neutral-80 dark:bg-neutral-90 dark:text-neutral-40 dark:hover:text-neutral-10',
            ]"
            @click="emit('select', category)"
        >
            {{ category }}
        </button>
    </div>
</template>
