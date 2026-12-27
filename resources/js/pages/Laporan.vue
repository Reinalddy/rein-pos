<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { toast } from 'vue-sonner';
import ReportComparisonBarChart from '@/components/pos/reports/ReportComparisonBarChart.vue';
import ReportDailyChart from '@/components/pos/reports/ReportDailyChart.vue';
import ReportPaymentMethodChart from '@/components/pos/reports/ReportPaymentMethodChart.vue';
import ReportSummaryCards from '@/components/pos/reports/ReportSummaryCards.vue';
import ReportTabs from '@/components/pos/reports/ReportTabs.vue';
import ReportToolbar from '@/components/pos/reports/ReportToolbar.vue';
import PosLayout from '@/layouts/PosLayout.vue';
import type {
    ComparisonBarItem,
    DailyReportPoint,
    PaymentMethodStat,
    ReportPeriod,
    ReportTab,
} from '@/types/report';

const props = withDefaults(
    defineProps<{
        summary: {
            totalTransactions: number;
            totalIncome: number;
            totalExpense: number;
            grossProfit: number;
        };
        dailyData: DailyReportPoint[];
        paymentStats: PaymentMethodStat[];
        comparisonBars: ComparisonBarItem[];
        period?: ReportPeriod;
    }>(),
    {
        period: 'all',
    },
);

const selectedPeriod = ref<ReportPeriod>(props.period);
const activeTab = ref<ReportTab>('pendapatan');

watch(selectedPeriod, (newPeriod) => {
    router.get(
        '/laporan',
        { period: newPeriod },
        { preserveState: true, preserveScroll: true, replace: true },
    );
});

function handlePrintReport() {
    toast.info('Fitur Cetak Laporan akan segera ditambahkan.');
}
</script>

<template>
    <Head title="Laporan" />

    <PosLayout
        title="Laporan"
        store-name="Analisa keuangan dan performa toko"
        active-menu="laporan"
    >
        <section class="flex-1 overflow-y-auto p-4 sm:p-6">
            <div class="mx-auto flex w-full max-w-[1440px] flex-col gap-4">
                <ReportToolbar
                    v-model="selectedPeriod"
                    @print="handlePrintReport"
                />

                <ReportSummaryCards
                    :total-transactions="props.summary.totalTransactions"
                    :total-income="props.summary.totalIncome"
                    :total-expense="props.summary.totalExpense"
                    :gross-profit="props.summary.grossProfit"
                />

                <ReportTabs v-model="activeTab" />

                <div
                    class="space-y-4 rounded-2xl border border-neutral-30 bg-neutral-10 p-4 shadow-pos-sm sm:p-5 dark:border-neutral-80 dark:bg-neutral-100"
                >
                    <ReportDailyChart
                        :data="props.dailyData"
                        :active-tab="activeTab"
                    />

                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                        <ReportPaymentMethodChart :stats="props.paymentStats" />

                        <ReportComparisonBarChart
                            :data="props.comparisonBars"
                        />
                    </div>
                </div>
            </div>
        </section>
    </PosLayout>
</template>
