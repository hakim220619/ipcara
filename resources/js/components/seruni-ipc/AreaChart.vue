<script setup lang="ts">
import { computed } from 'vue';

/**
 * Grafik area sederhana skor 0–100 (mis. skor per topik pre-test atau post-test).
 */
const props = withDefaults(
    defineProps<{
        data: { label: string; value: number }[];
        color?: string;
        width?: number;
        height?: number;
        /** Tampilkan label sumbu X (nama dapat dilihat lewat tooltip titik). */
        showLabels?: boolean;
    }>(),
    { color: '#0ea5e9', width: 240, height: 140, showLabels: true },
);

const pad = { left: 24, right: 8, top: 10, bottom: 20 };
const innerW = computed(() => props.width - pad.left - pad.right);
const innerH = computed(() => props.height - pad.top - pad.bottom);
const x = (i: number) =>
    pad.left + (innerW.value * i) / Math.max(1, props.data.length - 1);
const y = (v: number) =>
    pad.top + innerH.value * (1 - Math.max(0, Math.min(100, v)) / 100);
const line = computed(() =>
    props.data.map((d, i) => `${x(i)},${y(d.value)}`).join(' '),
);
const area = computed(
    () => `${x(0)},${y(0)} ${line.value} ${x(props.data.length - 1)},${y(0)}`,
);
const gradientId = `area-${Math.random().toString(36).slice(2, 8)}`;
</script>

<template>
    <svg
        :viewBox="`0 0 ${width} ${height}`"
        class="h-auto w-full"
        role="img"
        aria-label="Grafik skor"
    >
        <defs>
            <linearGradient :id="gradientId" x1="0" x2="0" y1="0" y2="1">
                <stop offset="0%" :stop-color="color" stop-opacity="0.45" />
                <stop offset="100%" :stop-color="color" stop-opacity="0.04" />
            </linearGradient>
        </defs>
        <g v-for="t in [0, 20, 40, 60, 80, 100]" :key="t">
            <line
                :x1="pad.left"
                :x2="width - pad.right"
                :y1="y(t)"
                :y2="y(t)"
                stroke="rgb(226 232 240)"
                stroke-dasharray="3 3"
            />
            <text
                :x="pad.left - 4"
                :y="y(t)"
                text-anchor="end"
                dominant-baseline="middle"
                class="fill-slate-400 text-[8px]"
            >
                {{ t }}
            </text>
        </g>
        <polygon
            v-if="data.length > 1"
            :points="area"
            :fill="`url(#${gradientId})`"
        />
        <polyline
            :points="line"
            fill="none"
            :stroke="color"
            stroke-width="2"
            stroke-linejoin="round"
        />
        <circle
            v-for="(d, i) in data"
            :key="d.label"
            :cx="x(i)"
            :cy="y(d.value)"
            r="2.5"
            :fill="color"
        >
            <title>{{ d.label }}: {{ Math.round(d.value) }}</title>
        </circle>
        <text
            v-for="(d, i) in showLabels ? data : []"
            :key="`l-${d.label}`"
            :x="x(i)"
            :y="height - 6"
            text-anchor="middle"
            class="fill-slate-400 text-[7px]"
        >
            {{ d.label }}
        </text>
    </svg>
</template>
