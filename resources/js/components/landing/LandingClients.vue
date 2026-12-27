<script setup lang="ts">
const clients = [
    'Sumber Rezeki',
    'Kopi Nusantara',
    'Martabak 88',
    'Warung Kita',
    'Fresh Mart',
    'Bakery House',
];
</script>

<template>
    <section class="bg-neutral-10 py-12 dark:bg-neutral-100">
        <div class="mx-auto max-w-6xl px-4 text-center sm:px-6">
            <h2
                class="text-lg font-bold text-neutral-100 sm:text-xl dark:text-neutral-10"
            >
                Dipercaya Berbagai Bisnis Kuliner & Retail
            </h2>
            <p class="mt-1.5 text-xs text-neutral-70 sm:text-sm dark:text-neutral-40">
                Digunakan oleh ratusan kasir dan pemilik toko di seluruh
                Indonesia
            </p>

            <div
                class="mt-8 grid grid-cols-2 items-center gap-4 sm:grid-cols-3 lg:grid-cols-6"
            >
                <div
                    v-for="client in clients"
                    :key="client"
                    class="flex h-12 items-center justify-center rounded-xl border border-neutral-30 bg-neutral-20/50 px-3 text-xs font-bold tracking-wide text-neutral-70 dark:border-neutral-80 dark:bg-neutral-90 dark:text-neutral-40"
                >
                    {{ client }}
                </div>
            </div>
        </div>
    </section>
</template>
