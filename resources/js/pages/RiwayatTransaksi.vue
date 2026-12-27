<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import { toast } from 'vue-sonner';
import TransactionDetailModal from '@/components/pos/transactions/TransactionDetailModal.vue';
import TransactionSummaryCards from '@/components/pos/transactions/TransactionSummaryCards.vue';
import TransactionTable from '@/components/pos/transactions/TransactionTable.vue';
import TransactionToolbar from '@/components/pos/transactions/TransactionToolbar.vue';
import PosLayout from '@/layouts/PosLayout.vue';
import type {
    TransactionPeriodFilter,
    TransactionRecord,
} from '@/types/transaction';

const props = withDefaults(
    defineProps<{
        transactions: TransactionRecord[];
        period?: TransactionPeriodFilter;
    }>(),
    {
        period: 'all',
    },
);

const selectedPeriod = ref<TransactionPeriodFilter>(props.period);
const searchQuery = ref('');
const activeDetail = ref<TransactionRecord | null>(null);

watch(selectedPeriod, (newPeriod) => {
    router.get(
        '/riwayat-transaksi',
        { period: newPeriod },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        },
    );
});

const filteredTransactions = computed(() => {
    const query = searchQuery.value.trim().toLowerCase();
    return props.transactions.filter((trx) => {
        if (!query) return true;
        return (
            trx.code.toLowerCase().includes(query) ||
            trx.cashier.toLowerCase().includes(query) ||
            trx.paymentMethod.toLowerCase().includes(query) ||
            trx.items.some((i) => i.name.toLowerCase().includes(query))
        );
    });
});

const totalSales = computed(() =>
    filteredTransactions.value.reduce((sum, t) => sum + t.totalPayment, 0),
);

const totalGrossProfit = computed(() =>
    filteredTransactions.value.reduce((sum, t) => sum + t.grossProfit, 0),
);

function handlePrint(trx: TransactionRecord) {
    toast.info(`Mencetak struk ${trx.code}...`);
}
</script>

<template>
    <Head title="Riwayat Transaksi" />

    <PosLayout
        title="Riwayat Transaksi"
        store-name="Lihat dan kelola riwayat penjualan"
        active-menu="riwayat"
    >
        <section class="flex-1 overflow-y-auto p-4 sm:p-6">
            <div class="mx-auto flex w-full max-w-[1440px] flex-col gap-4">
                <div
                    class="space-y-4 rounded-2xl border border-neutral-30 bg-neutral-10 p-4 shadow-pos-sm sm:p-6 dark:border-neutral-80 dark:bg-neutral-100"
                >
                    <TransactionSummaryCards
                        :total-transactions="filteredTransactions.length"
                        :total-sales="totalSales"
                        :gross-profit="totalGrossProfit"
                    />

                    <TransactionToolbar
                        v-model:period="selectedPeriod"
                        v-model:search="searchQuery"
                    />

                    <TransactionTable
                        :transactions="filteredTransactions"
                        :total-count="props.transactions.length"
                        @view="(t) => (activeDetail = t)"
                        @print="handlePrint"
                    />
                </div>
            </div>
        </section>

        <TransactionDetailModal
            :transaction="activeDetail"
            @close="activeDetail = null"
            @print="handlePrint"
        />
    </PosLayout>
</template>
