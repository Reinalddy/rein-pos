<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { toast } from 'vue-sonner';
import ExpenseFormModal from '@/components/pos/expenses/ExpenseFormModal.vue';
import ExpenseHeaderActions from '@/components/pos/expenses/ExpenseHeaderActions.vue';
import ExpenseSummaryBanner from '@/components/pos/expenses/ExpenseSummaryBanner.vue';
import ExpenseTable from '@/components/pos/expenses/ExpenseTable.vue';
import ExpenseToolbar from '@/components/pos/expenses/ExpenseToolbar.vue';
import { SAMPLE_EXPENSES } from '@/data/expenses';
import PosLayout from '@/layouts/PosLayout.vue';
import type {
    ExpenseCategory,
    ExpenseFormData,
    ExpensePeriodFilter,
    ExpenseRecord,
} from '@/types/expense';

const expenses = ref<ExpenseRecord[]>([...SAMPLE_EXPENSES]);
const selectedCategory = ref<'Semua kategori' | ExpenseCategory>(
    'Semua kategori',
);
const selectedPeriod = ref<ExpensePeriodFilter>('all');
const searchQuery = ref('');

const modalOpen = ref(false);
const editingExpense = ref<ExpenseRecord | null>(null);

const filteredExpenses = computed(() => {
    const query = searchQuery.value.trim().toLowerCase();
    return expenses.value.filter((item) => {
        const matchesCategory =
            selectedCategory.value === 'Semua kategori' ||
            item.category === selectedCategory.value;
        const matchesQuery =
            !query ||
            item.description.toLowerCase().includes(query) ||
            item.category.toLowerCase().includes(query) ||
            item.user.toLowerCase().includes(query);
        return matchesCategory && matchesQuery;
    });
});

const totalAmount = computed(() =>
    filteredExpenses.value.reduce((sum, item) => sum + item.amount, 0),
);

function openAddModal() {
    editingExpense.value = null;
    modalOpen.value = true;
}

function openEditModal(expense: ExpenseRecord) {
    editingExpense.value = expense;
    modalOpen.value = true;
}

function handleSave(payload: ExpenseFormData) {
    if (editingExpense.value) {
        const index = expenses.value.findIndex(
            (e) => e.id === editingExpense.value?.id,
        );
        if (index !== -1) {
            expenses.value[index] = {
                id: editingExpense.value.id,
                ...payload,
            };
            toast.success('Pengeluaran berhasil diperbarui.');
        }
    } else {
        expenses.value.unshift({
            id: String(Date.now()),
            ...payload,
        });
        toast.success('Pengeluaran berhasil ditambahkan.');
    }
    modalOpen.value = false;
}

function handleDelete(expense: ExpenseRecord) {
    expenses.value = expenses.value.filter((e) => e.id !== expense.id);
    toast.success(`Pengeluaran "${expense.description}" berhasil dihapus.`);
}

function handlePrint() {
    toast.info('Fitur Cetak Pengeluaran akan terhubung setelah backend siap.');
}
</script>

<template>
    <Head title="Pengeluaran Toko" />

    <PosLayout
        title="Pengeluaran Toko"
        store-name="Catat dan kelola pengeluaran operasional"
        active-menu="pengeluaran"
    >
        <section class="flex-1 overflow-y-auto p-4 sm:p-6">
            <div class="mx-auto flex w-full max-w-[1440px] flex-col gap-4">
                <div
                    class="space-y-4 rounded-2xl border border-neutral-30 bg-neutral-10 p-4 shadow-pos-sm sm:p-6 dark:border-neutral-80 dark:bg-neutral-100"
                >
                    <ExpenseHeaderActions
                        @print="handlePrint"
                        @add="openAddModal"
                    />

                    <ExpenseSummaryBanner
                        :total-amount="totalAmount"
                        :count="filteredExpenses.length"
                    />

                    <ExpenseToolbar
                        v-model:category="selectedCategory"
                        v-model:period="selectedPeriod"
                        v-model:search="searchQuery"
                    />

                    <ExpenseTable
                        :expenses="filteredExpenses"
                        :total-count="expenses.length"
                        @edit="openEditModal"
                        @delete="handleDelete"
                    />
                </div>
            </div>
        </section>

        <ExpenseFormModal
            :open="modalOpen"
            :editing-expense="editingExpense"
            @close="modalOpen = false"
            @save="handleSave"
        />
    </PosLayout>
</template>
