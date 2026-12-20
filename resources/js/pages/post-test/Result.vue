<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ArrowRight, Award, CheckCircle2, Clock, XCircle } from '@lucide/vue';
import { computed } from 'vue';
import { shortModuleTitle } from '@/lib/moduleLabel';
import AreaChart from '@/components/seruni-ipc/AreaChart.vue';
import GlowCard from '@/components/seruni-ipc/GlowCard.vue';
import StatRing from '@/components/seruni-ipc/StatRing.vue';
import { Button } from '@/components/ui/button';
import LearningReport, {
    type LearningReportData,
} from '@/components/seruni-ipc/LearningReport.vue';
import { result as postTestResult } from '@/routes/post-test';

type Level = 'rendah' | 'sedang' | 'tinggi';

const props = defineProps<{
    result: {
        correct: number;
        total: number;
        total_points: number;
        max_points: number;
        percent: number;
        pre_percent: number | null;
        passing_score: number;
        is_passed: boolean;
        duration_seconds: number | null;
        finished_at: string | null;
    };
    topics: {
        id: number;
        code: string;
        title: string;
        correct: number | null;
        total: number | null;
        score: number;
        percent: number;
        level: Level;
        pre_score: number | null;
    }[];
    criteria: {
        level: Level;
        label: string;
        min_score: number;
        max_score: number;
    }[];
    overallLevel: Level;
    attitude: AttitudeSummary | null;
    preAttitude: AttitudeSummary | null;
    report: LearningReportData;
}>();

type AttitudeSummary = {
    score: number;
    min: number;
    max: number;
    dimensions: { name: string; score: number; min: number; max: number }[];
};

// Status keseluruhan berdasarkan KKM (skor pengetahuan ≥ KKM).
const overallColor = computed(() =>
    props.result.is_passed ? 'var(--color-success)' : 'var(--color-warning)',
);
const overallLabel = computed(() =>
    props.result.is_passed ? 'Mencapai KKM' : 'Belum mencapai KKM',
);

function scrollToReport() {
    document
        .getElementById('laporan')
        ?.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Hasil Post-Test', href: postTestResult() }],
    },
});

const duration = computed(() => {
    const s = props.result.duration_seconds ?? 0;
    return `${Math.floor(s / 60)} mnt ${s % 60} dtk`;
});

const formatNumber = (value: number) =>
    Number.isInteger(value) ? String(value) : value.toFixed(1);

const formatPercent = (value: number) => `${formatNumber(value)}%`;

// Grafik skor per topik untuk kartu "Hasil Evaluasi Akhir".
const preSeries = computed(() =>
    props.topics.map((t) => ({
        label: shortModuleTitle(t.title),
        value: t.pre_score ?? 0,
    })),
);
const postSeries = computed(() =>
    props.topics.map((t) => ({
        label: shortModuleTitle(t.title),
        value: t.score,
    })),
);
</script>

<template>
    <Head title="Hasil Post-Test" />

    <div class="bg-grid-glow flex flex-1 flex-col gap-5 p-4 md:p-6">
        <div>
            <span
                class="bg-accent text-accent-foreground inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium"
            >
                <Award class="size-3.5" /> Langkah 3 dari 3 · Evaluasi Akhir
            </span>
            <h1 class="mt-2 text-2xl font-bold tracking-tight">
                Hasil Post-Test Anda
            </h1>
            <p v-if="result.finished_at" class="text-muted-foreground text-sm">
                Diselesaikan pada {{ result.finished_at }}
            </p>
        </div>

        <GlowCard class="items-center gap-5 md:p-8">
            <h2 class="text-center text-xl font-bold md:text-2xl">
                Hasil Evaluasi Akhir - Post-Test
            </h2>
            <div
                class="grid w-full items-center gap-4 rounded-2xl border border-sky-100 p-4 md:grid-cols-[1fr_auto_1fr]"
            >
                <div>
                    <p class="text-center text-lg font-bold">
                        Pre-Test ({{
                            result.pre_percent === null
                                ? '-'
                                : Math.round(result.pre_percent)
                        }}%)
                    </p>
                    <AreaChart
                        :data="preSeries"
                        color="#38bdf8"
                        :show-labels="false"
                    />
                </div>
                <p class="text-center text-3xl font-black text-slate-700">VS</p>
                <div>
                    <p class="text-center text-lg font-bold">
                        Post-Test ({{ Math.round(result.percent) }}%)
                    </p>
                    <AreaChart
                        :data="postSeries"
                        color="#2563eb"
                        :show-labels="false"
                    />
                </div>
            </div>
            <p
                class="flex items-center gap-2 text-4xl font-black tracking-wide"
                :class="
                    result.is_passed ? 'text-emerald-600' : 'text-amber-500'
                "
            >
                <CheckCircle2 v-if="result.is_passed" class="size-10" />
                <XCircle v-else class="size-10" />
                {{ result.is_passed ? 'LULUS' : 'BELUM LULUS' }}
            </p>
        </GlowCard>

        <GlowCard class="md:p-7">
            <div
                class="flex flex-col items-center gap-6 md:flex-row md:items-center md:gap-10"
            >
                <StatRing
                    :value="result.percent"
                    :size="168"
                    :stroke="14"
                    :color="overallColor"
                    label="Skor pengetahuan"
                />
                <div
                    class="grid w-full flex-1 gap-3 sm:grid-cols-2 xl:grid-cols-4"
                >
                    <div class="bg-secondary/60 rounded-2xl p-4">
                        <p class="text-muted-foreground text-xs">
                            Skor Sikap (ASPS)
                        </p>
                        <p class="mt-1 text-3xl font-bold tabular-nums">
                            {{ attitude?.score ?? '-'
                            }}<span class="text-muted-foreground text-lg"
                                >/{{ attitude?.max ?? 170 }}</span
                            >
                        </p>
                        <p class="text-muted-foreground text-xs">
                            pre-test {{ preAttitude?.score ?? '-' }}
                        </p>
                    </div>
                    <div class="bg-secondary/60 rounded-2xl p-4">
                        <p class="text-muted-foreground text-xs">
                            Skor Pengetahuan
                        </p>
                        <p class="mt-1 text-3xl font-bold tabular-nums">
                            {{ formatPercent(result.percent) }}
                        </p>
                        <p
                            class="text-xs font-medium"
                            :style="{ color: overallColor }"
                        >
                            {{ overallLabel }}
                        </p>
                    </div>
                    <div class="bg-secondary/60 rounded-2xl p-4">
                        <p class="text-muted-foreground text-xs">
                            Jawaban Benar
                        </p>
                        <p class="mt-1 text-3xl font-bold tabular-nums">
                            {{ result.correct
                            }}<span class="text-muted-foreground text-lg"
                                >/{{ result.total }}</span
                            >
                        </p>
                        <p class="text-muted-foreground text-xs">soal</p>
                    </div>
                    <div class="bg-secondary/60 rounded-2xl p-4">
                        <p class="text-muted-foreground text-xs">Status</p>
                        <p
                            class="mt-1 flex items-center gap-1.5 text-lg font-semibold"
                            :class="
                                result.is_passed
                                    ? 'text-success'
                                    : 'text-destructive'
                            "
                        >
                            <CheckCircle2
                                v-if="result.is_passed"
                                class="size-5"
                            />
                            <XCircle v-else class="size-5" />
                            {{ result.is_passed ? 'Tuntas' : 'Belum tuntas' }}
                        </p>
                        <p
                            class="text-muted-foreground mt-1 flex items-center gap-1 text-xs"
                        >
                            <Clock class="size-3" /> {{ duration }} · KKM
                            {{ result.passing_score }}%
                        </p>
                    </div>
                </div>
            </div>
        </GlowCard>

        <Button
            size="lg"
            class="w-full bg-gradient-to-r from-cyan-500 to-fuchsia-600 text-white shadow-[0_0_18px_rgba(34,211,238,0.45)] hover:brightness-110 sm:w-auto sm:self-center"
            @click="scrollToReport"
        >
            Lihat Laporan &amp; Kesimpulan <ArrowRight />
        </Button>

        <LearningReport id="laporan" class="scroll-mt-4" :report="report" />
    </div>
</template>
