<script setup lang="ts">
import { X } from '@lucide/vue';
import { reactive, watch } from 'vue';
import { EXPENSE_CATEGORIES } from '@/data/expenses';
import type { ExpenseFormData, ExpenseRecord } from '@/types/expense';

const props = defineProps<{
    open: boolean;
    editingExpense: ExpenseRecord | null;
}>();

const emit = defineEmits<{
    (e: 'close'): void;
    (e: 'save', payload: ExpenseFormData): void;
}>();

function nowFormatted() {
    const d = new Date();
    const pad = (n: number) => String(n).padStart(2, '0');
    return `${pad(d.getDate())}/${pad(d.getMonth() + 1)}/${d.getFullYear()} ${pad(d.getHours())}:${pad(d.getMinutes())}`;
}

const form = reactive<ExpenseFormData>({
    dateTime: nowFormatted(),
    category: 'Listrik',
    description: '',
    amount: 0,
    user: 'Owner',
});

watch(
    () => [props.open, props.editingExpense] as const,
    ([isOpen, expense]) => {
        if (!isOpen) return;
        if (expense) {
            Object.assign(form, {
                dateTime: expense.dateTime,
                category: expense.category,
                description: expense.description,
                amount: expense.amount,
                user: expense.user,
            });
        } else {
            Object.assign(form, {
                dateTime: nowFormatted(),
                category: 'Listrik',
                description: '',
                amount: 0,
                user: 'Owner',
            });
        }
    },
);

function handleSubmit() {
    if (!form.description.trim() || form.amount <= 0) return;
    emit('save', { ...form });
}
</script>

<template>
    <Transition
        enter-active-class="transition-opacity duration-150"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition-opacity duration-150"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div
            v-if="open"
            class="fixed inset-0 z-50 flex items-center justify-center bg-neutral-100/50 p-4 backdrop-blur-[1px]"
            @click.self="emit('close')"
        >
            <div
                class="w-full max-w-md rounded-2xl border border-neutral-30 bg-neutral-10 shadow-pos-lg dark:border-neutral-80 dark:bg-neutral-100"
            >
                <div
                    class="flex items-center justify-between border-b border-neutral-30 px-5 py-4 dark:border-neutral-80"
                >
                    <h2 class="text-base font-bold text-neutral-100 dark:text-neutral-10">
                        {{
                            editingExpense
                                ? 'Edit Pengeluaran'
                                : 'Tambah Pengeluaran'
                        }}
                    </h2>
                    <button
                        type="button"
                        class="flex size-8 items-center justify-center rounded-lg text-neutral-70 hover:bg-neutral-20 dark:hover:bg-neutral-90"
                        @click="emit('close')"
                    >
                        <X class="size-4" />
                    </button>
                </div>

                <form class="space-y-4 p-5" @submit.prevent="handleSubmit">
                    <div>
                        <label class="mb-1 block text-xs font-medium text-neutral-80 dark:text-neutral-40">
                            Kategori pengeluaran
                        </label>
                        <select
                            v-model="form.category"
                            class="h-10 w-full rounded-lg border border-neutral-30 bg-neutral-10 px-3 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                        >
                            <option
                                v-for="cat in EXPENSE_CATEGORIES"
                                :key="cat"
                                :value="cat"
                            >
                                {{ cat }}
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-medium text-neutral-80 dark:text-neutral-40">
                            Deskripsi
                        </label>
                        <input
                            v-model="form.description"
                            type="text"
                            required
                            placeholder="Contoh: Bayar listrik bulan januari"
                            class="h-10 w-full rounded-lg border border-neutral-30 bg-neutral-10 px-3 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                        />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-neutral-80 dark:text-neutral-40">
                                Nominal (Rp)
                            </label>
                            <input
                                v-model.number="form.amount"
                                type="number"
                                min="1"
                                required
                                class="h-10 w-full rounded-lg border border-neutral-30 bg-neutral-10 px-3 text-sm tabular-nums focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                            />
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-neutral-80 dark:text-neutral-40">
                                Pengguna
                            </label>
                            <input
                                v-model="form.user"
                                type="text"
                                required
                                class="h-10 w-full rounded-lg border border-neutral-30 bg-neutral-10 px-3 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                            />
                        </div>
                    </div>

                    <div
                        class="flex items-center justify-end gap-2.5 border-t border-neutral-30 pt-4 dark:border-neutral-80"
                    >
                        <button
                            type="button"
                            class="h-10 rounded-xl border border-neutral-30 px-4 text-xs font-medium text-neutral-80 hover:bg-neutral-20 dark:border-neutral-80 dark:text-neutral-30 dark:hover:bg-neutral-90"
                            @click="emit('close')"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="h-10 rounded-xl bg-pos-primary px-5 text-xs font-semibold text-neutral-10 shadow-pos-sm hover:bg-pos-primary-hover"
                        >
                            {{
                                editingExpense
                                    ? 'Simpan Perubahan'
                                    : 'Simpan Pengeluaran'
                            }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </Transition>
</template>
