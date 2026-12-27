<script setup lang="ts">
import { computed } from 'vue';
import type { PaymentMethodStat } from '@/types/report';

const props = defineProps<{
    stats: PaymentMethodStat[];
}>();

const radius = 58;
const circumference = 2 * Math.PI * radius;

const segments = computed(() => {
    let offset = 0;
    return props.stats.map((stat) => {
        const dash = (stat.percentage / 100) * circumference;
        const segment = {
            ...stat,
            dashArray: `${dash} ${circumference - dash}`,
            dashOffset: -offset,
        };
        offset += dash;
        return segment;
    });
});
</script>

<template>
    <div
        class="rounded-2xl border border-neutral-30 bg-neutral-10 p-4 shadow-pos-xs sm:p-5 dark:border-neutral-80 dark:bg-neutral-90"
    >
        <h3 class="mb-4 text-sm font-bold text-neutral-100 dark:text-neutral-10">
            Metode Pembayaran
        </h3>

        <div
            class="flex flex-col items-center gap-6 sm:flex-row sm:justify-around"
        >
            <!-- SVG Donut -->
            <svg
                viewBox="0 0 160 160"
                class="size-40 shrink-0 -rotate-90"
                role="img"
                aria-label="Grafik metode pembayaran"
            >
                <circle
                    v-for="seg in segments"
                    :key="seg.label"
                    cx="80"
                    cy="80"
                    :r="radius"
                    fill="none"
                    :stroke="seg.color"
                    stroke-width="26"
                    :stroke-dasharray="seg.dashArray"
                    :stroke-dashoffset="seg.dashOffset"
                />
            </svg>

            <!-- Legend -->
            <div class="w-full max-w-[220px] space-y-3 text-xs">
                <div
                    v-for="stat in stats"
                    :key="stat.label"
                    class="flex items-center justify-between gap-3"
                >
                    <div class="flex items-center gap-2">
                        <span
                            class="size-2.5 shrink-0 rounded-full"
                            :style="{ backgroundColor: stat.color }"
                        />
                        <span class="font-medium text-neutral-80 dark:text-neutral-30">
                            {{ stat.label }}
                        </span>
                    </div>
                    <span class="font-semibold text-neutral-100 tabular-nums dark:text-neutral-10">
                        {{ stat.count }} ({{
                            stat.percentage.toFixed(2).replace('.', ',')
                        }}%)
                    </span>
                </div>
            </div>
        </div>
    </div>
</template>
