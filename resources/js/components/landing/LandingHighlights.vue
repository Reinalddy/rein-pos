<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight, CheckCircle2, Layers, Wallet } from '@lucide/vue';
import { dashboard } from '@/routes';

const highlights = [
    {
        icon: Layers,
        badge: 'Multi-Cabang & Role',
        title: 'Kontrol stok & kasir di banyak cabang tanpa ribet',
        description:
            'Atur hak akses Owner, Admin, dan Kasir dengan aman. Setiap cabang memiliki stok dan laporan sendiri yang langsung terintegrasi ke dashboard pusat.',
        points: [
            'Katalog produk terpusat dengan stok per cabang',
            'Notifikasi otomatis saat stok menyentuh batas minimum',
            'Audit trail riwayat keluar-masuk stok yang transparan',
        ],
    },
    {
        icon: Wallet,
        badge: 'Keuangan & Pengeluaran',
        title: 'Pantau laba kotor & pengeluaran operasional setiap hari',
        description:
            'Catat biaya listrik, gaji, sewa, dan perlengkapan langsung di dalam sistem sehingga Anda selalu tahu margin keuntungan bersih toko secara akurat.',
        points: [
            'Snapshot harga beli & jual per transaksi',
            'Grafik perbandingan pendapatan vs pengeluaran',
            'Cetak struk thermal 58mm/88mm dan ekspor laporan',
        ],
    },
];
</script>

<template>
    <section
        id="keunggulan"
        class="bg-neutral-10 py-14 sm:py-20 dark:bg-neutral-100"
    >
        <div class="mx-auto max-w-6xl space-y-16 px-4 sm:px-6">
            <div
                v-for="(item, idx) in highlights"
                :key="item.title"
                class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12"
            >
                <!-- Visual Card -->
                <div
                    :class="[
                        'lg:col-span-5',
                        idx % 2 === 1 ? 'lg:order-2' : '',
                    ]"
                >
                    <div
                        class="flex aspect-[4/3] flex-col items-center justify-center rounded-2xl border border-neutral-30 bg-pos-primary-surface/25 p-8 text-center shadow-pos-sm dark:border-neutral-80 dark:bg-neutral-90"
                    >
                        <div
                            class="mb-4 flex size-16 items-center justify-center rounded-2xl bg-pos-primary text-neutral-10 shadow-pos-md"
                        >
                            <component :is="item.icon" class="size-8" />
                        </div>
                        <span
                            class="rounded-full bg-neutral-10 px-3 py-1 text-xs font-semibold text-pos-primary shadow-pos-xs dark:bg-neutral-100 dark:text-pos-secondary"
                        >
                            {{ item.badge }}
                        </span>
                    </div>
                </div>

                <!-- Copy -->
                <div
                    :class="[
                        'space-y-4 lg:col-span-7',
                        idx % 2 === 1 ? 'lg:order-1' : '',
                    ]"
                >
                    <h3
                        class="text-2xl font-bold text-neutral-100 sm:text-3xl dark:text-neutral-10"
                    >
                        {{ item.title }}
                    </h3>
                    <p
                        class="text-sm leading-relaxed text-neutral-70 dark:text-neutral-40"
                    >
                        {{ item.description }}
                    </p>
                    <ul class="space-y-2 pt-1">
                        <li
                            v-for="point in item.points"
                            :key="point"
                            class="flex items-start gap-2.5 text-sm text-neutral-80 dark:text-neutral-30"
                        >
                            <CheckCircle2
                                class="mt-0.5 size-4 shrink-0 text-pos-primary dark:text-pos-secondary"
                            />
                            <span>{{ point }}</span>
                        </li>
                    </ul>
                    <div class="pt-2">
                        <Link
                            :href="dashboard().url"
                            class="inline-flex h-10 items-center gap-2 rounded-xl bg-pos-primary px-5 text-xs font-semibold text-neutral-10 shadow-pos-sm transition-colors hover:bg-pos-primary-hover sm:text-sm"
                        >
                            <span>Lihat Demo</span>
                            <ArrowRight class="size-4" />
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
