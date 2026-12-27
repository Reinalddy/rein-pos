<script setup lang="ts">
import { BarChart3, Package, ShoppingCart } from '@lucide/vue';

const features = [
    {
        icon: ShoppingCart,
        title: 'Kasir Cepat & Akurat',
        description:
            'Proses transaksi hitungan detik dengan shortcut keyboard (F2, F7, F9), diskon fleksibel, PPN otomatis, dan pembayaran Tunai, QRIS, maupun Debit.',
    },
    {
        icon: Package,
        title: 'Stok Multi-Cabang',
        description:
            'Kelola katalog produk terpusat dengan stok & batas minimum terpisah per cabang, lengkap dengan peringatan otomatis saat stok menipis.',
    },
    {
        icon: BarChart3,
        title: 'Laporan Keuangan Real-Time',
        description:
            'Pantau pendapatan harian, pengeluaran operasional, metode pembayaran, dan laba kotor secara instan dalam grafik yang mudah dipahami.',
    },
];
</script>

<template>
    <section id="fitur" class="bg-neutral-10 py-14 sm:py-20 dark:bg-neutral-100">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="mx-auto max-w-2xl text-center">
                <h2
                    class="text-2xl font-bold text-neutral-100 sm:text-3xl dark:text-neutral-10"
                >
                    Kelola seluruh operasional toko dalam satu sistem
                </h2>
                <p
                    class="mt-2.5 text-sm text-neutral-70 dark:text-neutral-40"
                >
                    Dirancang khusus agar kasir cepat bekerja dan pemilik toko
                    mudah mengambil keputusan.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
                <article
                    v-for="item in features"
                    :key="item.title"
                    class="rounded-2xl border border-neutral-30 bg-neutral-10 p-6 text-center shadow-pos-sm transition-all hover:border-pos-primary-border hover:shadow-pos-md dark:border-neutral-80 dark:bg-neutral-90"
                >
                    <div
                        class="mx-auto mb-4 flex size-12 items-center justify-center rounded-2xl bg-pos-primary-surface/55 text-pos-primary dark:bg-pos-primary/30 dark:text-pos-secondary"
                    >
                        <component :is="item.icon" class="size-6" />
                    </div>
                    <h3
                        class="text-base font-bold text-neutral-100 dark:text-neutral-10"
                    >
                        {{ item.title }}
                    </h3>
                    <p
                        class="mt-2 text-xs leading-relaxed text-neutral-70 sm:text-sm dark:text-neutral-40"
                    >
                        {{ item.description }}
                    </p>
                </article>
            </div>
        </div>
    </section>
</template>
