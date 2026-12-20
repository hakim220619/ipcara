<script setup lang="ts">
import { computed } from 'vue';

/**
 * Grafik radar (jaring laba-laba) skor 0–100 per topik.
 */
const props = withDefaults(
    defineProps<{
        data: { label: string; value: number }[];
        size?: number;
    }>(),
    { size: 320 },
);

const center = computed(() => props.size / 2);
const radius = computed(() => props.size / 2 - 58);
const angle = (i: number) =>
    (Math.PI * 2 * i) / Math.max(3, props.data.length) - Math.PI / 2;
const point = (i: number, value: number) => {
    const r = (radius.value * Math.max(0, Math.min(100, value))) / 100;
    return [
        center.value + r * Math.cos(angle(i)),
        center.value + r * Math.sin(angle(i)),
    ];
};
const ring = (level: number) =>
    props.data.map((_, i) => point(i, level).join(',')).join(' ');
const shape = computed(() =>
    props.data.map((d, i) => point(i, d.value).join(',')).join(' '),
);
const labelPos = (i: number) => {
    const r = radius.value + 32;
    return {
        x: center.value + r * Math.cos(angle(i)),
        y: center.value + r * Math.sin(angle(i)),
    };
};
</script>

<template>
    <svg
        :viewBox="`0 0 ${size} ${size}`"
        class="mx-auto h-auto w-full max-w-[340px]"
        role="img"
        aria-label="Grafik radar skor per topik"
    >
        <polygon
            v-for="level in [20, 40, 60, 80, 100]"
            :key="level"
            :points="ring(level)"
            fill="none"
            stroke="rgb(203 213 225)"
            stroke-width="1"
        />
        <line
            v-for="(_, i) in data"
            :key="`axis-${i}`"
            :x1="center"
            :y1="center"
            :x2="point(i, 100)[0]"
            :y2="point(i, 100)[1]"
            stroke="rgb(226 232 240)"
        />
        <polygon
            :points="shape"
            fill="rgba(14,165,233,0.28)"
            stroke="rgb(14 165 233)"
            stroke-width="2"
            stroke-linejoin="round"
        />
        <circle
            v-for="(d, i) in data"
            :key="`dot-${i}`"
            :cx="point(i, d.value)[0]"
            :cy="point(i, d.value)[1]"
            r="3.5"
            fill="rgb(2 132 199)"
        >
            <title>{{ d.label }}: {{ Math.round(d.value) }}</title>
        </circle>
        <text
            v-for="(d, i) in data"
            :key="`label-${i}`"
            :x="labelPos(i).x"
            :y="labelPos(i).y"
            text-anchor="middle"
            dominant-baseline="middle"
            class="fill-slate-600 text-[10px] font-semibold"
        >
            <tspan
                v-for="(word, w) in d.label.split(' ')"
                :key="w"
                :x="labelPos(i).x"
                :dy="
                    w === 0
                        ? `${-0.55 * (d.label.split(' ').length - 1)}em`
                        : '1.1em'
                "
            >
                {{ word }}
            </tspan>
        </text>
    </svg>
</template>
