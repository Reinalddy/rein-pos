<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { computed, onUnmounted, ref, watch } from 'vue';
import { toast } from 'vue-sonner';
import ExpenseFormModal from '@/components/pos/expenses/ExpenseFormModal.vue';
import ExpenseHeaderActions from '@/components/pos/expenses/ExpenseHeaderActions.vue';
import ExpenseSummaryBanner from '@/components/pos/expenses/ExpenseSummaryBanner.vue';
import ExpenseTable from '@/components/pos/expenses/ExpenseTable.vue';
import ExpenseToolbar from '@/components/pos/expenses/ExpenseToolbar.vue';
import PosToastNotification from '@/components/pos/PosToastNotification.vue';
import PosLayout from '@/layouts/PosLayout.vue';
import type {
    ExpenseCategory,
    ExpenseFormData,
    ExpensePeriodFilter,
    ExpenseRecord,
} from '@/types/expense';

const props = withDefaults(
    defineProps<{
        expenses: ExpenseRecord[];
        period?: ExpensePeriodFilter;
    }>(),
    {
        period: 'all',
    },
);

const selectedCategory = ref<'Semua kategori' | ExpenseCategory>(
    'Semua kategori',
);
const selectedPeriod = ref<ExpensePeriodFilter>(props.period);
const searchQuery = ref('');

const modalOpen = ref(false);
const editingExpense = ref<ExpenseRecord | null>(null);
const toastVisible = ref(false);
const toastMessage = ref('');
let toastTimer: ReturnType<typeof setTimeout> | null = null;

function showNotification(message: string) {
    toastMessage.value = message;
    toastVisible.value = true;
    if (toastTimer) clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        toastVisible.value = false;
    }, 2500);
}

onUnmounted(() => {
    if (toastTimer) clearTimeout(toastTimer);
});

watch(selectedPeriod, (newPeriod) => {
    router.get(
        '/pengeluaran',
        { period: newPeriod },
        { preserveState: true, preserveScroll: true, replace: true },
    );
});

const filteredExpenses = computed(() => {
    const query = searchQuery.value.trim().toLowerCase();
    return props.expenses.filter((item) => {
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

function showFirstError(errors: Record<string, string>) {
    toast.error(Object.values(errors)[0] || 'Gagal memproses pengeluaran.');
}

function handleSave(payload: ExpenseFormData) {
    if (editingExpense.value) {
        router.put(`/pengeluaran/${editingExpense.value.id}`, payload, {
            preserveScroll: true,
            onSuccess: () => {
                modalOpen.value = false;
                showNotification('Pengeluaran berhasil diperbarui');
            },
            onError: showFirstError,
        });
        return;
    }

    router.post('/pengeluaran', payload, {
        preserveScroll: true,
        onSuccess: () => {
            modalOpen.value = false;
            showNotification('Pengeluaran berhasil ditambahkan');
        },
        onError: showFirstError,
    });
}

function handleDelete(expense: ExpenseRecord) {
    router.delete(`/pengeluaran/${expense.id}`, {
        preserveScroll: true,
        onSuccess: () => showNotification('Pengeluaran berhasil dihapus'),
        onError: showFirstError,
    });
}

function handlePrint() {
    toast.info('Fitur Cetak Pengeluaran akan segera ditambahkan.');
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
                        :total-count="props.expenses.length"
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

        <PosToastNotification :visible="toastVisible" :message="toastMessage" />
    </PosLayout>
</template>
