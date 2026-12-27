<script setup lang="ts">
import { Pencil, Trash2 } from '@lucide/vue';
import { EXPENSE_CATEGORY_BADGE_CLASS } from '@/data/expenses';
import { formatRupiah } from '@/lib/currency';
import type { ExpenseRecord } from '@/types/expense';

defineProps<{
    expense: ExpenseRecord;
}>();

const emit = defineEmits<{
    (e: 'edit', expense: ExpenseRecord): void;
    (e: 'delete', expense: ExpenseRecord): void;
}>();
</script>

<template>
    <article
        class="rounded-xl border border-neutral-30 bg-neutral-10 p-4 shadow-pos-xs dark:border-neutral-80 dark:bg-neutral-90"
    >
        <div class="flex items-start justify-between gap-2">
            <div class="min-w-0">
                <p class="text-[11px] text-neutral-60">
                    {{ expense.dateTime }} • {{ expense.user }}
                </p>
                <p
                    class="mt-1 text-sm font-semibold text-neutral-100 dark:text-neutral-10"
                >
                    {{ expense.description }}
                </p>
            </div>

            <span
                :class="[
                    'shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-semibold',
                    EXPENSE_CATEGORY_BADGE_CLASS[expense.category],
                ]"
            >
                {{ expense.category }}
            </span>
        </div>

        <div
            class="mt-3 flex items-center justify-between border-t border-neutral-30 pt-3 dark:border-neutral-80"
        >
            <p class="text-sm font-bold text-red-600 tabular-nums dark:text-red-400">
                {{ formatRupiah(expense.amount) }}
            </p>

            <div class="flex items-center gap-1.5">
                <button
                    type="button"
                    class="inline-flex size-8 items-center justify-center rounded-lg border border-neutral-30 text-pos-primary hover:bg-pos-primary-surface/40 dark:border-neutral-80 dark:text-pos-secondary"
                    :aria-label="`Edit ${expense.description}`"
                    @click="emit('edit', expense)"
                >
                    <Pencil class="size-3.5" />
                </button>
                <button
                    type="button"
                    class="inline-flex size-8 items-center justify-center rounded-lg border border-neutral-30 text-red-600 hover:bg-red-50 dark:border-neutral-80 dark:text-red-400 dark:hover:bg-red-950/30"
                    :aria-label="`Hapus ${expense.description}`"
                    @click="emit('delete', expense)"
                >
                    <Trash2 class="size-3.5" />
                </button>
            </div>
        </div>
    </article>
</template>
