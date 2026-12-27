<script setup lang="ts">
import { Building2, Receipt, ShieldCheck, Store } from '@lucide/vue';

const stats = [
    { icon: Store, value: '2.400+', label: 'Toko Aktif' },
    { icon: Building2, value: '450+', label: 'Cabang Terhubung' },
    { icon: Receipt, value: '1,2 Juta+', label: 'Transaksi / Bulan' },
    { icon: ShieldCheck, value: '99,9%', label: 'Uptime Sistem' },
];
</script>

<template>
    <section
        id="statistik"
        class="bg-neutral-20/70 py-14 sm:py-16 dark:bg-neutral-90/40"
    >
        <div
            class="mx-auto grid max-w-6xl grid-cols-1 items-center gap-10 px-4 sm:px-6 lg:grid-cols-12"
        >
            <div class="lg:col-span-5">
                <h2
                    class="text-2xl leading-snug font-bold text-neutral-100 sm:text-3xl dark:text-neutral-10"
                >
                    Membantu bisnis lokal
                    <span class="block text-pos-primary dark:text-pos-secondary">
                        berkembang lebih cepat
                    </span>
                </h2>
                <p class="mt-2.5 text-sm text-neutral-70 dark:text-neutral-40">
                    Dari warung kuliner hingga retail multi-cabang, semua
                    tercatat rapi tanpa repot rekap manual.
                </p>
            </div>

            <div
                class="grid grid-cols-2 gap-5 sm:gap-6 lg:col-span-7"
            >
                <div
                    v-for="stat in stats"
                    :key="stat.label"
                    class="flex items-center gap-3.5 rounded-2xl border border-neutral-30 bg-neutral-10 p-4 shadow-pos-xs dark:border-neutral-80 dark:bg-neutral-100"
                >
                    <div
                        class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-pos-primary-surface/50 text-pos-primary dark:bg-pos-primary/25 dark:text-pos-secondary"
                    >
                        <component :is="stat.icon" class="size-5" />
                    </div>
                    <div class="min-w-0">
                        <p
                            class="truncate text-lg font-bold text-neutral-100 tabular-nums sm:text-xl dark:text-neutral-10"
                        >
                            {{ stat.value }}
                        </p>
                        <p class="truncate text-xs text-neutral-60">
                            {{ stat.label }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
