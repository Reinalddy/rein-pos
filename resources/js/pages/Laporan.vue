<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import { toast } from 'vue-sonner';
import ReportComparisonBarChart from '@/components/pos/reports/ReportComparisonBarChart.vue';
import ReportDailyChart from '@/components/pos/reports/ReportDailyChart.vue';
import ReportPaymentMethodChart from '@/components/pos/reports/ReportPaymentMethodChart.vue';
import ReportSummaryCards from '@/components/pos/reports/ReportSummaryCards.vue';
import ReportTabs from '@/components/pos/reports/ReportTabs.vue';
import ReportToolbar from '@/components/pos/reports/ReportToolbar.vue';
import {
    COMPARISON_BAR_DATA,
    DAILY_REPORT_DATA,
    PAYMENT_METHOD_STATS,
    REPORT_SUMMARY,
} from '@/data/reportData';
import PosLayout from '@/layouts/PosLayout.vue';
import type { ReportPeriod, ReportTab } from '@/types/report';

const selectedPeriod = ref<ReportPeriod>('all');
const activeTab = ref<ReportTab>('pendapatan');

function handlePrintReport() {
    toast.info('Fitur Cetak Laporan akan terhubung setelah backend siap.');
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
                    :total-transactions="REPORT_SUMMARY.totalTransactions"
                    :total-income="REPORT_SUMMARY.totalIncome"
                    :total-expense="REPORT_SUMMARY.totalExpense"
                    :gross-profit="REPORT_SUMMARY.grossProfit"
                />

                <ReportTabs v-model="activeTab" />

                <div
                    class="space-y-4 rounded-2xl border border-neutral-30 bg-neutral-10 p-4 shadow-pos-sm sm:p-5 dark:border-neutral-80 dark:bg-neutral-100"
                >
                    <ReportDailyChart
                        :data="DAILY_REPORT_DATA"
                        :active-tab="activeTab"
                    />

                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                        <ReportPaymentMethodChart
                            :stats="PAYMENT_METHOD_STATS"
                        />

                        <ReportComparisonBarChart
                            :data="COMPARISON_BAR_DATA"
                        />
                    </div>
                </div>
            </div>
        </section>
    </PosLayout>
</template>
