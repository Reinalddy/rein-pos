<script setup lang="ts">
import { Eye, Printer, ReceiptText } from '@lucide/vue';
import TransactionMobileCard from '@/components/pos/transactions/TransactionMobileCard.vue';
import { formatRupiah } from '@/lib/currency';
import type { TransactionRecord } from '@/types/transaction';

defineProps<{
    transactions: TransactionRecord[];
    totalCount: number;
}>();

const emit = defineEmits<{
    (e: 'view', transaction: TransactionRecord): void;
    (e: 'print', transaction: TransactionRecord): void;
}>();
</script>

<template>
    <div class="space-y-3">
        <!-- Empty State -->
        <div
            v-if="transactions.length === 0"
            class="flex flex-col items-center justify-center rounded-xl border border-dashed border-neutral-40 bg-neutral-10 px-6 py-14 text-center dark:border-neutral-80 dark:bg-neutral-90"
        >
            <ReceiptText class="mb-3 size-10 text-neutral-50" />
            <p class="text-sm font-semibold text-neutral-90 dark:text-neutral-20">
                Riwayat transaksi tidak ditemukan
            </p>
            <p class="mt-1 text-xs text-neutral-60">
                Coba ubah filter periode atau kata kunci pencarian.
            </p>
        </div>

        <template v-else>
            <!-- Mobile Card List (< md) -->
            <div class="space-y-3 md:hidden">
                <TransactionMobileCard
                    v-for="trx in transactions"
                    :key="trx.id"
                    :transaction="trx"
                    @view="(t) => emit('view', t)"
                    @print="(t) => emit('print', t)"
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
                                    No. Transaksi
                                </th>
                                <th class="px-4 py-3 font-semibold whitespace-nowrap">
                                    Tanggal/Jam
                                </th>
                                <th class="px-4 py-3 font-semibold whitespace-nowrap">
                                    Kasir
                                </th>
                                <th class="px-4 py-3 text-right font-semibold whitespace-nowrap">
                                    Total item
                                </th>
                                <th class="px-4 py-3 text-right font-semibold whitespace-nowrap">
                                    Total pembayaran
                                </th>
                                <th class="px-4 py-3 font-semibold whitespace-nowrap">
                                    Metode bayar
                                </th>
                                <th class="px-4 py-3 text-center font-semibold whitespace-nowrap">
                                    Status
                                </th>
                                <th class="px-4 py-3 text-center font-semibold whitespace-nowrap">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-30 dark:divide-neutral-80">
                            <tr
                                v-for="trx in transactions"
                                :key="trx.id"
                                class="transition-colors hover:bg-neutral-20/50 dark:hover:bg-neutral-100/40"
                            >
                                <td
                                    class="px-4 py-3.5 font-medium whitespace-nowrap text-neutral-100 dark:text-neutral-10"
                                >
                                    {{ trx.code }}
                                </td>
                                <td
                                    class="px-4 py-3.5 whitespace-nowrap text-neutral-80 tabular-nums dark:text-neutral-40"
                                >
                                    {{ trx.dateTime }}
                                </td>
                                <td
                                    class="px-4 py-3.5 whitespace-nowrap text-neutral-90 dark:text-neutral-20"
                                >
                                    {{ trx.cashier }}
                                </td>
                                <td
                                    class="px-4 py-3.5 text-right whitespace-nowrap text-neutral-90 tabular-nums dark:text-neutral-20"
                                >
                                    {{ trx.totalItems }}
                                </td>
                                <td
                                    class="px-4 py-3.5 text-right font-medium whitespace-nowrap text-neutral-100 tabular-nums dark:text-neutral-10"
                                >
                                    {{ formatRupiah(trx.totalPayment) }}
                                </td>
                                <td
                                    class="px-4 py-3.5 whitespace-nowrap text-neutral-80 dark:text-neutral-40"
                                >
                                    {{ trx.paymentMethod }}
                                </td>
                                <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                    <span
                                        :class="[
                                            'inline-flex items-center justify-center rounded-full px-3 py-0.5 text-[11px] font-semibold',
                                            trx.status === 'Lunas'
                                                ? 'bg-pos-secondary text-neutral-10'
                                                : 'bg-red-100 text-red-700 dark:bg-red-950/50 dark:text-red-400',
                                        ]"
                                    >
                                        {{ trx.status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button
                                            type="button"
                                            class="rounded-md p-1.5 text-pos-primary transition-colors hover:bg-pos-primary-surface/50 dark:text-pos-secondary dark:hover:bg-pos-primary/30"
                                            :aria-label="`Lihat detail ${trx.code}`"
                                            @click="emit('view', trx)"
                                        >
                                            <Eye class="size-3.5" />
                                        </button>
                                        <button
                                            type="button"
                                            class="rounded-md p-1.5 text-pos-primary transition-colors hover:bg-pos-primary-surface/50 dark:text-pos-secondary dark:hover:bg-pos-primary/30"
                                            :aria-label="`Cetak struk ${trx.code}`"
                                            @click="emit('print', trx)"
                                        >
                                            <Printer class="size-3.5" />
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
            Menampilkan {{ transactions.length > 0 ? 1 : 0 }} -
            {{ transactions.length }} dari {{ totalCount }} data
        </p>
    </div>
</template>
