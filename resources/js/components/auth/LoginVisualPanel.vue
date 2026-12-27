<script setup lang="ts">
import { Lock, ShieldCheck } from '@lucide/vue';
</script>

<template>
    <div
        class="hidden flex-col items-center justify-between rounded-2xl bg-pos-primary-surface/35 p-8 lg:flex dark:bg-neutral-90"
    >
        <div class="flex flex-1 flex-col items-center justify-center">
            <!-- Security Visual Card -->
            <div class="relative flex items-center justify-center">
                <!-- Shield Badge -->
                <div
                    class="absolute -top-5 -left-6 z-10 flex size-14 items-center justify-center rounded-2xl bg-emerald-500 text-white shadow-pos-lg"
                >
                    <ShieldCheck class="size-7" />
                </div>

                <!-- Phone / POS Terminal Mockup -->
                <div
                    class="flex w-52 flex-col items-center rounded-3xl border-4 border-pos-primary/20 bg-neutral-10 px-6 py-10 shadow-pos-lg dark:border-pos-secondary/30 dark:bg-neutral-100"
                >
                    <div
                        class="mb-5 flex size-14 items-center justify-center rounded-2xl bg-pos-primary-surface/60 text-pos-primary dark:bg-pos-primary/30 dark:text-pos-secondary"
                    >
                        <Lock class="size-7" />
                    </div>

                    <div
                        class="flex items-center gap-2 rounded-xl border border-pos-primary-border/60 bg-pos-primary-surface/25 px-4 py-2 dark:border-pos-primary dark:bg-neutral-90"
                    >
                        <span
                            v-for="n in 4"
                            :key="n"
                            class="size-2.5 rounded-full bg-pos-primary dark:bg-pos-secondary"
                        />
                    </div>

                    <p
                        class="mt-5 text-center text-xs font-semibold text-neutral-90 dark:text-neutral-20"
                    >
                        Akses Kasir Terlindungi
                    </p>
                    <p class="mt-1 text-center text-[11px] text-neutral-60">
                        Multi-cabang & role terkelola oleh Owner/Admin
                    </p>
                </div>
            </div>
        </div>

        <!-- Indicator Dots -->
        <div class="mt-6 flex items-center gap-2">
            <span class="h-1.5 w-6 rounded-full bg-pos-primary dark:bg-pos-secondary" />
            <span class="size-1.5 rounded-full bg-neutral-40 dark:bg-neutral-70" />
            <span class="size-1.5 rounded-full bg-neutral-40 dark:bg-neutral-70" />
        </div>
    </div>
</template>
