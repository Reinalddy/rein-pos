<script setup lang="ts">
import { reactive, watch } from 'vue';
import PosModal from '@/components/pos/ui/PosModal.vue';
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
        Object.assign(
            form,
            expense
                ? {
                      dateTime: expense.dateTime,
                      category: expense.category,
                      description: expense.description,
                      amount: expense.amount,
                      user: expense.user,
                  }
                : {
                      dateTime: nowFormatted(),
                      category: 'Listrik',
                      description: '',
                      amount: 0,
                      user: 'Owner',
                  },
        );
    },
);

function handleSubmit() {
    if (!form.description.trim() || form.amount <= 0) return;
    emit('save', { ...form });
}
</script>

<template>
    <PosModal
        :open="open"
        :title="editingExpense ? 'Edit Pengeluaran' : 'Tambah Pengeluaran'"
        @close="emit('close')"
    >
        <form
            id="expense-item-form"
            class="space-y-4"
            @submit.prevent="handleSubmit"
        >
            <div>
                <label class="mb-1 block text-xs font-medium text-neutral-80 dark:text-neutral-40">
                    Kategori pengeluaran
                </label>
                <select
                    v-model="form.category"
                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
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
                    class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                />
            </div>

            <div class="grid grid-cols-2 gap-3.5">
                <div>
                    <label class="mb-1 block text-xs font-medium text-neutral-80 dark:text-neutral-40">
                        Nominal (Rp)
                    </label>
                    <input
                        v-model.number="form.amount"
                        type="number"
                        min="1"
                        required
                        class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3 text-sm tabular-nums focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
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
                        class="h-10 w-full rounded-xl border border-neutral-30 bg-neutral-10 px-3 text-sm focus:border-pos-primary focus:ring-2 focus:ring-pos-primary-focus focus:outline-none dark:border-neutral-80 dark:bg-neutral-90"
                    />
                </div>
            </div>
        </form>

        <template #footer>
            <div class="grid grid-cols-2 gap-3">
                <button
                    type="button"
                    class="h-10 rounded-xl border border-pos-primary-border bg-neutral-10 text-xs font-semibold text-pos-primary hover:bg-pos-primary-surface/30 dark:border-pos-primary dark:bg-neutral-90 dark:text-pos-secondary"
                    @click="emit('close')"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    form="expense-item-form"
                    class="h-10 rounded-xl bg-pos-primary text-xs font-semibold text-neutral-10 shadow-pos-sm hover:bg-pos-primary-hover"
                >
                    Simpan
                </button>
            </div>
        </template>
    </PosModal>
</template>
