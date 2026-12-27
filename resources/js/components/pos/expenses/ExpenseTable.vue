<script setup lang="ts">
import { Pencil, Trash2, Wallet } from '@lucide/vue';
import ExpenseMobileCard from '@/components/pos/expenses/ExpenseMobileCard.vue';
import { EXPENSE_CATEGORY_BADGE_CLASS } from '@/data/expenses';
import { formatRupiah } from '@/lib/currency';
import type { ExpenseRecord } from '@/types/expense';

defineProps<{
    expenses: ExpenseRecord[];
    totalCount: number;
}>();

const emit = defineEmits<{
    (e: 'edit', expense: ExpenseRecord): void;
    (e: 'delete', expense: ExpenseRecord): void;
}>();
</script>

<template>
    <div class="space-y-3">
        <!-- Empty State -->
        <div
            v-if="expenses.length === 0"
            class="flex flex-col items-center justify-center rounded-xl border border-dashed border-neutral-40 bg-neutral-10 px-6 py-14 text-center dark:border-neutral-80 dark:bg-neutral-90"
        >
            <Wallet class="mb-3 size-10 text-neutral-50" />
            <p class="text-sm font-semibold text-neutral-90 dark:text-neutral-20">
                Data pengeluaran tidak ditemukan
            </p>
            <p class="mt-1 text-xs text-neutral-60">
                Coba ubah filter kategori atau kata kunci pencarian.
            </p>
        </div>

        <template v-else>
            <!-- Mobile Card List (< md) -->
            <div class="space-y-3 md:hidden">
                <ExpenseMobileCard
                    v-for="expense in expenses"
                    :key="expense.id"
                    :expense="expense"
                    @edit="(e) => emit('edit', e)"
                    @delete="(e) => emit('delete', e)"
                />
            </div>

            <!-- Desktop Table (md+) -->
            <div
                class="hidden overflow-hidden rounded-xl border border-neutral-30 bg-neutral-10 shadow-pos-xs md:block dark:border-neutral-80 dark:bg-neutral-90"
            >
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left text-xs">
                        <thead>
                            <tr
                                class="border-b border-neutral-30 bg-neutral-20/70 text-neutral-90 dark:border-neutral-80 dark:bg-neutral-100/60 dark:text-neutral-30"
                            >
                                <th class="px-4 py-3 font-semibold whitespace-nowrap">
                                    Tanggal
                                </th>
                                <th class="px-4 py-3 font-semibold whitespace-nowrap">
                                    Kategori pengeluaran
                                </th>
                                <th class="px-4 py-3 font-semibold">
                                    Deskripsi
                                </th>
                                <th class="px-4 py-3 text-right font-semibold whitespace-nowrap">
                                    Nominal
                                </th>
                                <th class="px-4 py-3 font-semibold whitespace-nowrap">
                                    Pengguna
                                </th>
                                <th class="px-4 py-3 text-center font-semibold whitespace-nowrap">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-30 dark:divide-neutral-80">
                            <tr
                                v-for="expense in expenses"
                                :key="expense.id"
                                class="transition-colors hover:bg-neutral-20/50 dark:hover:bg-neutral-100/40"
                            >
                                <td
                                    class="px-4 py-3.5 whitespace-nowrap text-neutral-80 tabular-nums dark:text-neutral-40"
                                >
                                    {{ expense.dateTime }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <span
                                        :class="[
                                            'inline-flex items-center justify-center rounded-full px-3 py-0.5 text-[11px] font-semibold',
                                            EXPENSE_CATEGORY_BADGE_CLASS[
                                                expense.category
                                            ],
                                        ]"
                                    >
                                        {{ expense.category }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 font-medium text-neutral-100 dark:text-neutral-10">
                                    {{ expense.description }}
                                </td>
                                <td
                                    class="px-4 py-3.5 text-right font-semibold whitespace-nowrap text-red-600 tabular-nums dark:text-red-400"
                                >
                                    {{ formatRupiah(expense.amount) }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-neutral-80 dark:text-neutral-40">
                                    {{ expense.user }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button
                                            type="button"
                                            class="rounded-md p-1.5 text-pos-primary transition-colors hover:bg-pos-primary-surface/50 dark:text-pos-secondary dark:hover:bg-pos-primary/30"
                                            :aria-label="`Edit ${expense.description}`"
                                            @click="emit('edit', expense)"
                                        >
                                            <Pencil class="size-3.5" />
                                        </button>
                                        <button
                                            type="button"
                                            class="rounded-md p-1.5 text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/30"
                                            :aria-label="`Hapus ${expense.description}`"
                                            @click="emit('delete', expense)"
                                        >
                                            <Trash2 class="size-3.5" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </template>

        <!-- Footer Summary -->
        <p class="text-xs text-neutral-70 dark:text-neutral-50">
            Menampilkan {{ expenses.length > 0 ? 1 : 0 }} -
            {{ expenses.length }} dari {{ totalCount }} data
        </p>
    </div>
</template>
