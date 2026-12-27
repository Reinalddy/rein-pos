<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight, CheckCircle2, QrCode, TrendingUp } from '@lucide/vue';
import { dashboard } from '@/routes';
</script>

<template>
    <section
        id="beranda"
        class="bg-neutral-20/70 py-14 sm:py-20 lg:py-24 dark:bg-neutral-90/40"
    >
        <div
            class="mx-auto grid max-w-6xl grid-cols-1 items-center gap-12 px-4 sm:px-6 lg:grid-cols-12"
        >
            <!-- Left Copy -->
            <div class="space-y-6 lg:col-span-6">
                <div
                    class="inline-flex items-center gap-2 rounded-full border border-pos-primary-border/60 bg-pos-primary-surface/40 px-3.5 py-1 text-xs font-semibold text-pos-primary dark:bg-pos-primary/20 dark:text-pos-secondary"
                >
                    <span>POS Multi-Cabang untuk UMKM & Retail</span>
                </div>

                <h1
                    class="text-3xl leading-tight font-bold tracking-tight text-neutral-100 sm:text-5xl dark:text-neutral-10"
                >
                    Kelola kasir & stok
                    <span class="block text-pos-primary dark:text-pos-secondary">
                        dalam satu sistem
                    </span>
                </h1>

                <p
                    class="max-w-lg text-sm leading-relaxed text-neutral-70 sm:text-base dark:text-neutral-40"
                >
                    Catat penjualan lebih cepat, pantau stok barang secara
                    real-time di seluruh cabang, dan dapatkan laporan laba kotor
                    otomatis setiap hari.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <Link
                        :href="dashboard().url"
                        class="inline-flex h-11 items-center gap-2 rounded-xl bg-pos-primary px-6 text-sm font-semibold text-neutral-10 shadow-pos-sm transition-colors hover:bg-pos-primary-hover"
                    >
                        <span>Mulai Sekarang</span>
                        <ArrowRight class="size-4" />
                    </Link>
                    <a
                        href="#fitur"
                        class="inline-flex h-11 items-center rounded-xl border border-neutral-40 bg-neutral-10 px-5 text-sm font-semibold text-neutral-90 shadow-pos-xs transition-colors hover:border-pos-primary hover:text-pos-primary dark:border-neutral-80 dark:bg-neutral-100 dark:text-neutral-20"
                    >
                        Pelajari Fitur
                    </a>
                </div>
            </div>

            <!-- Right POS Preview Card -->
            <div class="lg:col-span-6">
                <div
                    class="rounded-2xl border border-neutral-30 bg-neutral-10 p-5 shadow-pos-lg dark:border-neutral-80 dark:bg-neutral-100"
                >
                    <div class="mb-4 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-neutral-60">
                                Ringkasan Hari Ini
                            </p>
                            <p
                                class="text-xl font-bold text-pos-primary tabular-nums dark:text-pos-secondary"
                            >
                                Rp 13.100.000
                            </p>
                        </div>
                        <span
                            class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-400"
                        >
                            <TrendingUp class="size-3.5" />
                            +18,4%
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div
                            class="rounded-xl border border-neutral-30 bg-neutral-20/60 p-3.5 dark:border-neutral-80 dark:bg-neutral-90"
                        >
                            <p class="text-[11px] text-neutral-60">
                                Transaksi Selesai
                            </p>
                            <p
                                class="mt-1 text-lg font-bold text-neutral-100 tabular-nums dark:text-neutral-10"
                            >
                                54 Order
                            </p>
                        </div>
                        <div
                            class="rounded-xl border border-neutral-30 bg-neutral-20/60 p-3.5 dark:border-neutral-80 dark:bg-neutral-90"
                        >
                            <p class="text-[11px] text-neutral-60">
                                Laba Kotor
                            </p>
                            <p
                                class="mt-1 text-lg font-bold text-emerald-600 tabular-nums dark:text-emerald-400"
                            >
                                Rp 5.100.000
                            </p>
                        </div>
                    </div>

                    <div
                        class="mt-4 flex flex-wrap items-center justify-between gap-2 rounded-xl bg-pos-primary-surface/35 px-4 py-3 text-xs font-medium text-pos-primary dark:bg-pos-primary/20 dark:text-pos-secondary"
                    >
                        <span class="flex items-center gap-1.5">
                            <CheckCircle2 class="size-4" />
                            Sinkronisasi stok otomatis
                        </span>
                        <span class="flex items-center gap-1.5">
                            <QrCode class="size-4" />
                            Tunai, QRIS & Debit
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
