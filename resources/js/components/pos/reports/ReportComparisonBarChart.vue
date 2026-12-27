<script setup lang="ts">
import { ref } from 'vue';
import { formatRupiah } from '@/lib/currency';
import type { ComparisonBarItem } from '@/types/report';

defineProps<{
    data: ComparisonBarItem[];
}>();

const hoveredIndex = ref<number | null>(null);

const width = 440;
const height = 220;
const padLeft = 64;
const padRight = 16;
const padTop = 16;
const padBottom = 30;

const maxValue = 3500000;
const yTicks = [
    3500000, 3000000, 2500000, 2000000, 1500000, 1000000, 500000, 0,
];

const plotWidth = width - padLeft - padRight;
const plotHeight = height - padTop - padBottom;

function getY(value: number) {
    const ratio = Math.min(1, Math.max(0, value / maxValue));
    return padTop + plotHeight * (1 - ratio);
}

function getBarHeight(value: number) {
    const ratio = Math.min(1, Math.max(0, value / maxValue));
    return plotHeight * ratio;
}
</script>

<template>
    <div
        class="rounded-2xl border border-neutral-30 bg-neutral-10 p-4 shadow-pos-xs sm:p-5 dark:border-neutral-80 dark:bg-neutral-90"
    >
        <div class="mb-4 flex items-center justify-between gap-2">
            <h3 class="text-sm font-bold text-neutral-100 dark:text-neutral-10">
                Pendapatan vs Pengeluaran
            </h3>
            <div class="flex items-center gap-3 text-[11px] text-neutral-70 dark:text-neutral-40">
                <span class="flex items-center gap-1.5">
                    <span class="size-2 rounded-full bg-emerald-600" />
                    Pendapatan
                </span>
                <span class="flex items-center gap-1.5">
                    <span class="size-2 rounded-full bg-red-600" />
                    Pengeluaran
                </span>
            </div>
        </div>

        <div class="w-full overflow-x-auto">
            <svg
                :viewBox="`0 0 ${width} ${height}`"
                class="h-auto min-w-[340px] w-full"
                role="img"
                aria-label="Grafik perbandingan pendapatan dan pengeluaran"
            >
                <!-- Grid & Y Axis -->
                <g v-for="tick in yTicks" :key="tick">
                    <line
                        :x1="padLeft"
                        :y1="getY(tick)"
                        :x2="width - padRight"
                        :y2="getY(tick)"
                        stroke="currentColor"
                        class="text-neutral-30 dark:text-neutral-80"
                        stroke-dasharray="3 3"
                        stroke-width="1"
                    />
                    <text
                        :x="padLeft - 8"
                        :y="getY(tick) + 3.5"
                        text-anchor="end"
                        class="fill-neutral-60 text-[10px] tabular-nums"
                    >
                        {{ tick.toLocaleString('id-ID') }}
                    </text>
                </g>

                <!-- Grouped Bars -->
                <g
                    v-for="(item, idx) in data"
                    :key="item.label"
                    :transform="`translate(${padLeft + (idx + 0.5) * (plotWidth / data.length)}, 0)`"
                    class="cursor-pointer"
                    @mouseenter="hoveredIndex = idx"
                    @mouseleave="hoveredIndex = null"
                >
                    <!-- Income Bar (Green) -->
                    <rect
                        x="-26"
                        :y="getY(item.income)"
                        width="22"
                        :height="getBarHeight(item.income)"
                        rx="4"
                        fill="#16A34A"
                        :opacity="hoveredIndex === null || hoveredIndex === idx ? 1 : 0.55"
                    />
                    <!-- Expense Bar (Red) -->
                    <rect
                        x="4"
                        :y="getY(item.expense)"
                        width="22"
                        :height="getBarHeight(item.expense)"
                        rx="4"
                        fill="#DC2626"
                        :opacity="hoveredIndex === null || hoveredIndex === idx ? 1 : 0.55"
                    />

                    <!-- X Label -->
                    <text
                        x="0"
                        :y="height - 8"
                        text-anchor="middle"
                        class="fill-neutral-60 text-[10px]"
                    >
                        {{ item.label }}
                    </text>

                    <title>
                        {{ item.label }} — Pendapatan:
                        {{ formatRupiah(item.income) }}, Pengeluaran:
                        {{ formatRupiah(item.expense) }}
                    </title>
                </g>
            </svg>
        </div>
    </div>
</template>
