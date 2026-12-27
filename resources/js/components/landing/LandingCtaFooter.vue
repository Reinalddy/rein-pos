<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight, ShoppingCart } from '@lucide/vue';
import { dashboard, login } from '@/routes';
</script>

<template>
    <!-- Final CTA Banner -->
    <section class="bg-neutral-20/70 py-14 sm:py-16 dark:bg-neutral-90/40">
        <div class="mx-auto max-w-3xl px-4 text-center sm:px-6">
            <h2
                class="text-2xl font-bold text-neutral-100 sm:text-4xl dark:text-neutral-10"
            >
                Siap modernisasi sistem kasir toko Anda?
            </h2>
            <p class="mt-3 text-sm text-neutral-70 dark:text-neutral-40">
                Langsung coba tampilan Kasir, Barang & Stok, Laporan, dan
                Pengaturan Toko sekarang juga.
            </p>
            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                <Link
                    :href="dashboard().url"
                    class="inline-flex h-11 items-center gap-2 rounded-xl bg-pos-primary px-6 text-sm font-semibold text-neutral-10 shadow-pos-sm transition-colors hover:bg-pos-primary-hover"
                >
                    <span>Buka Aplikasi Kasir</span>
                    <ArrowRight class="size-4" />
                </Link>
                <Link
                    :href="login().url"
                    class="inline-flex h-11 items-center rounded-xl border border-neutral-40 bg-neutral-10 px-5 text-sm font-semibold text-neutral-90 shadow-pos-xs hover:border-pos-primary hover:text-pos-primary dark:border-neutral-80 dark:bg-neutral-100 dark:text-neutral-20"
                >
                    Masuk Akun
                </Link>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-pos-primary-pressed text-neutral-30">
        <div
            class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-6 px-4 py-10 sm:flex-row sm:px-6"
        >
            <div class="flex items-center gap-2.5">
                <div
                    class="flex size-9 items-center justify-center rounded-full bg-pos-primary text-neutral-10"
                >
                    <ShoppingCart class="size-4" />
                </div>
                <div>
                    <p class="text-sm font-bold text-neutral-10">
                        Thovalea POS
                    </p>
                    <p class="text-xs text-neutral-50">
                        Sistem Kasir & Inventori Multi-Cabang
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-5 text-xs text-neutral-40">
                <a href="#beranda" class="hover:text-neutral-10">Beranda</a>
                <a href="#fitur" class="hover:text-neutral-10">Fitur</a>
                <a href="#statistik" class="hover:text-neutral-10">Statistik</a>
                <a href="#keunggulan" class="hover:text-neutral-10">Keunggulan</a>
            </div>

            <p class="text-xs text-neutral-50">
                © {{ new Date().getFullYear() }} Thovalea POS. All rights
                reserved.
            </p>
        </div>
    </footer>
</template>
