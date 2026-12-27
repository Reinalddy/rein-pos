<script setup lang="ts">
import { computed, ref } from 'vue';
import { formatRupiah } from '@/lib/currency';
import type { DailyReportPoint, ReportTab } from '@/types/report';

const props = defineProps<{
    data: DailyReportPoint[];
    activeTab: ReportTab;
}>();

const activeIndex = ref(2);

const width = 760;
const height = 280;
const padLeft = 72;
const padRight = 24;
const padTop = 20;
const padBottom = 36;

const maxValue = 2000000;
const yTicks = [
    2000000, 1750000, 1500000, 1250000, 1000000, 750000, 500000, 250000, 0,
];

const chartTitle = computed(() => {
    if (props.activeTab === 'pengeluaran') return 'Pengeluaran Harian';
    if (props.activeTab === 'perbandingan') return 'Perbandingan Harian';
    return 'Pendapatan Harian';
});

const seriesColor = computed(() =>
    props.activeTab === 'pengeluaran' ? '#DC2626' : '#5E9AC3',
);

const plotWidth = width - padLeft - padRight;
const plotHeight = height - padTop - padBottom;

function getX(index: number) {
    if (props.data.length <= 1) return padLeft;
    return padLeft + (index / (props.data.length - 1)) * plotWidth;
}

function getY(value: number) {
    const ratio = Math.min(1, Math.max(0, value / maxValue));
    return padTop + plotHeight * (1 - ratio);
}

function getPointValue(point: DailyReportPoint) {
    if (props.activeTab === 'pengeluaran') return point.expense;
    return point.income;
}

const points = computed(() =>
    props.data.map((d, i) => ({
        ...d,
        value: getPointValue(d),
        x: getX(i),
        y: getY(getPointValue(d)),
    })),
);

const smoothPath = computed(() => {
    const pts = points.value;
    if (pts.length === 0) return '';
    let d = `M ${pts[0].x} ${pts[0].y}`;
    for (let i = 0; i < pts.length - 1; i++) {
        const curr = pts[i];
        const next = pts[i + 1];
        const cpX = (curr.x + next.x) / 2;
        d += ` C ${cpX} ${curr.y}, ${cpX} ${next.y}, ${next.x} ${next.y}`;
    }
    return d;
});

const activePoint = computed(
    () => points.value[activeIndex.value] ?? points.value[0],
);

const tooltipPos = computed(() => {
    const pt = activePoint.value;
    if (!pt) return { x: 0, y: 0 };
    const boxW = 148;
    const x = Math.min(width - boxW - 8, Math.max(padLeft + 8, pt.x + 12));
    const y = Math.max(padTop, pt.y - 26);
    return { x, y };
});
</script>

<template>
    <div
        class="rounded-2xl border border-neutral-30 bg-neutral-10 p-4 shadow-pos-xs sm:p-5 dark:border-neutral-80 dark:bg-neutral-90"
    >
        <h3 class="mb-4 text-sm font-bold text-neutral-100 dark:text-neutral-10">
            {{ chartTitle }}
        </h3>

        <div class="w-full overflow-x-auto">
            <svg
                :viewBox="`0 0 ${width} ${height}`"
                class="h-auto min-w-[540px] w-full"
                role="img"
                :aria-label="chartTitle"
            >
                <!-- Horizontal Grid Lines & Y Labels -->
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
                        :x="padLeft - 10"
                        :y="getY(tick) + 3.5"
                        text-anchor="end"
                        class="fill-neutral-60 text-[10px] tabular-nums"
                    >
                        {{ tick.toLocaleString('id-ID') }}
                    </text>
                </g>

                <!-- Vertical Grid Lines & X Labels -->
                <g v-for="(pt, idx) in points" :key="pt.label">
                    <line
                        :x1="pt.x"
                        :y1="padTop"
                        :x2="pt.x"
                        :y2="height - padBottom"
                        stroke="currentColor"
                        class="text-neutral-30 dark:text-neutral-80"
                        stroke-dasharray="3 3"
                        stroke-width="1"
                    />
                    <text
                        :x="pt.x"
                        :y="height - 10"
                        text-anchor="middle"
                        class="fill-neutral-60 text-[10px]"
                    >
                        {{ pt.label }}
                    </text>

                    <!-- Hover Hit Area -->
                    <rect
                        :x="pt.x - 28"
                        :y="padTop"
                        width="56"
                        :height="plotHeight"
                        fill="transparent"
                        class="cursor-pointer"
                        @mouseenter="activeIndex = idx"
                        @click="activeIndex = idx"
                    />
                </g>

                <!-- Smooth Line -->
                <path
                    :d="smoothPath"
                    fill="none"
                    :stroke="seriesColor"
                    stroke-width="2.25"
                    stroke-linecap="round"
                />

                <!-- Data Dots -->
                <g v-for="(pt, idx) in points" :key="`dot-${pt.label}`">
                    <circle
                        :cx="pt.x"
                        :cy="pt.y"
                        :r="activeIndex === idx ? 5 : 3.5"
                        :fill="activeIndex === idx ? '#073C64' : seriesColor"
                        stroke="#FFFFFF"
                        stroke-width="1.5"
                        class="cursor-pointer transition-all"
                        @mouseenter="activeIndex = idx"
                        @click="activeIndex = idx"
                    />
                </g>

                <!-- Floating Tooltip -->
                <g
                    v-if="activePoint"
                    :transform="`translate(${tooltipPos.x}, ${tooltipPos.y})`"
                >
                    <rect
                        width="148"
                        height="48"
                        rx="8"
                        fill="#0A2540"
                        class="drop-shadow-md"
                    />
                    <text
                        x="12"
                        y="20"
                        fill="#FFFFFF"
                        class="text-[11px] font-semibold"
                    >
                        {{ activePoint.fullDate }}
                    </text>
                    <rect
                        x="12"
                        y="28"
                        width="8"
                        height="8"
                        rx="2"
                        :fill="seriesColor"
                    />
                    <text
                        x="26"
                        y="36"
                        fill="#E2E8F0"
                        class="text-[10px] tabular-nums"
                    >
                        {{ formatRupiah(activePoint.value) }}
                    </text>
                </g>
            </svg>
        </div>
    </div>
</template>
