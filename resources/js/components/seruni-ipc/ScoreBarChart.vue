<script setup lang="ts">
/**
 * Grafik batang skor 0–100 per topik dengan garis bantu dan warna per batang.
 */
export type ScoreBar = {
    label: string;
    value: number;
    color: string;
    title?: string;
};

withDefaults(defineProps<{ data: ScoreBar[]; height?: number }>(), {
    height: 220,
});

const ticks = [100, 80, 60, 40, 20, 0];
</script>

<template>
    <div class="flex w-full gap-2">
        <div
            class="text-muted-foreground flex flex-col justify-between pb-6 text-right text-[10px] tabular-nums"
            :style="{ height: `${height}px` }"
        >
            <span v-for="t in ticks" :key="t" class="-translate-y-1.5">{{
                t
            }}</span>
        </div>
        <div class="relative flex-1">
            <div
                class="pointer-events-none absolute inset-x-0 top-0 flex flex-col justify-between"
                :style="{ height: `${height - 24}px` }"
                aria-hidden="true"
            >
                <div
                    v-for="t in ticks"
                    :key="t"
                    class="border-t border-dashed border-slate-200"
                ></div>
            </div>
            <div
                class="relative flex items-end gap-2"
                :style="{ height: `${height - 24}px` }"
            >
                <div
                    v-for="bar in data"
                    :key="bar.label"
                    class="group relative flex h-full flex-1 flex-col items-center justify-end"
                    :title="`${bar.title ?? bar.label}: ${Math.round(bar.value)}`"
                >
                    <span
                        class="mb-1 text-[10px] font-semibold tabular-nums opacity-0 transition-opacity group-hover:opacity-100"
                        >{{ Math.round(bar.value) }}</span
                    >
                    <div
                        class="w-full max-w-10 rounded-t-md shadow-sm transition-all duration-700"
                        :style="{
                            height: `${Math.max(2, bar.value)}%`,
                            background: bar.color,
                        }"
                    ></div>
                </div>
            </div>
            <div class="flex gap-2 pt-1.5">
                <span
                    v-for="bar in data"
                    :key="bar.label"
                    class="text-muted-foreground min-w-0 flex-1 text-center text-[9.5px] leading-tight font-semibold"
                    >{{ bar.label }}</span
                >
            </div>
        </div>
    </div>
</template>
