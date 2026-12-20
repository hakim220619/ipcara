<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowDown,
    ArrowRight,
    Info,
    Award,
    CheckCircle2,
    Clock,
    Sparkles,
    XCircle,
} from '@lucide/vue';
import { computed } from 'vue';
import { shortModuleTitle } from '@/lib/moduleLabel';
import GlowCard from '@/components/seruni-ipc/GlowCard.vue';
import ProgressBar from '@/components/seruni-ipc/ProgressBar.vue';
import RadarChart from '@/components/seruni-ipc/RadarChart.vue';
import ScoreBarChart from '@/components/seruni-ipc/ScoreBarChart.vue';
import StatRing from '@/components/seruni-ipc/StatRing.vue';
import {
    plan as preTestPlan,
    result as preTestResult,
} from '@/routes/pre-test';

type Status = 'prioritas' | 'dikuasai' | 'pelengkap' | 'tidak_diukur';

const props = defineProps<{
    result: {
        correct: number;
        total: number;
        percent: number;
        passing_score: number;
        is_passed: boolean;
        duration_seconds: number | null;
        finished_at: string | null;
    };
    attitude: {
        score: number;
        min: number;
        max: number;
        answered: number;
        dimensions: { name: string; score: number; min: number; max: number }[];
    } | null;
    modules: {
        id: number;
        code: string;
        title: string;
        status: Status;
        correct: number | null;
        total: number | null;
        priority: number | null;
        material: { title: string; slug: string } | null;
    }[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Hasil Pre-Test', href: preTestResult() }],
    },
});

const duration = computed(() => {
    const s = props.result.duration_seconds;
    if (!s) return '-';
    return `${Math.floor(s / 60)} mnt ${s % 60} dtk`;
});

// Skor per topik yang diukur langsung di pre-test (untuk grafik batang & radar).
const measured = computed(() =>
    props.modules
        .filter((m) => m.total)
        .map((m) => ({
            ...m,
            percent: Math.round(((m.correct ?? 0) / (m.total ?? 1)) * 100),
        })),
);
const bars = computed(() =>
    measured.value.map((m) => ({
        label: shortModuleTitle(m.title),
        title: m.title,
        value: m.percent,
        color:
            m.status === 'prioritas'
                ? 'linear-gradient(180deg, #38bdf8, #2563eb)'
                : 'linear-gradient(180deg, #5eead4, #0ea5e9)',
    })),
);

// Kebutuhan belajar: makin rendah skor, makin tinggi kebutuhan belajar.
const learningNeed = computed(() => {
    const p = props.result.percent;
    if (p >= props.result.passing_score)
        return { label: 'Rendah', class: 'text-emerald-600' };
    if (p >= 60) return { label: 'Sedang', class: 'text-amber-500' };
    return { label: 'Tinggi', class: 'text-rose-600' };
});

const requiredCount = computed(
    () => props.modules.filter((m) => m.priority !== null).length,
);

const attitudePercent = computed(() =>
    props.attitude
        ? Math.round(
              ((props.attitude.score - props.attitude.min) /
                  (props.attitude.max - props.attitude.min)) *
                  100,
          )
        : 0,
);
</script>

<template>
    <Head title="Hasil Pre-Test" />

    <div class="bg-grid-glow flex flex-1 flex-col gap-5 p-4 md:p-6">
        <div>
            <span
                class="bg-accent text-accent-foreground inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium"
            >
                <Award class="size-3.5" /> Langkah 2 dari 3
            </span>
            <h1 class="mt-2 text-2xl font-bold tracking-tight">
                Hasil Pre-Test Anda
            </h1>
            <p v-if="result.finished_at" class="text-muted-foreground text-sm">
                Diselesaikan pada {{ result.finished_at }}
            </p>
        </div>

        <a
            href="#langkah-berikutnya"
            class="flex items-center gap-4 rounded-2xl border-2 border-amber-300 bg-amber-50 p-4 text-amber-900 shadow-sm transition hover:bg-amber-100 md:p-5"
        >
            <span
                class="flex size-12 shrink-0 items-center justify-center rounded-full bg-amber-400 text-white shadow-md"
            >
                <Info class="size-7" />
            </span>
            <span class="flex-1 text-base leading-relaxed md:text-lg">
                <strong>Petunjuk:</strong> lihat hasil pre-test Anda di bawah,
                lalu klik tombol
                <strong class="rounded-md bg-blue-600 px-2 py-0.5 text-white"
                    >LANGKAH BERIKUTNYA</strong
                >
                di bagian paling bawah halaman untuk melihat rencana belajar
                Anda.
            </span>
            <ArrowDown class="size-7 shrink-0 animate-bounce text-amber-500" />
        </a>

        <GlowCard class="gap-6 md:p-7">
            <div
                class="rounded-2xl border border-sky-100 bg-gradient-to-r from-sky-50 to-white px-5 py-4"
            >
                <p class="text-2xl font-extrabold tracking-tight md:text-3xl">
                    Skor Anda:
                    <span :class="learningNeed.class"
                        >{{ Math.round(result.percent) }}%</span
                    >
                    <span class="text-lg font-bold md:text-2xl">
                        (Kebutuhan Belajar:
                        <span :class="learningNeed.class">{{
                            learningNeed.label
                        }}</span
                        >)</span
                    >
                </p>
            </div>

            <div class="grid gap-6 md:grid-cols-[1.4fr_1fr]">
                <div>
                    <p class="mb-3 text-center text-sm font-bold">
                        Skor per Topik
                    </p>
                    <ScoreBarChart :data="bars" />
                </div>
                <div>
                    <p class="mb-3 text-center text-sm font-bold">
                        Skor per Topik
                    </p>
                    <RadarChart
                        :data="
                            measured.map((m) => ({
                                label: shortModuleTitle(m.title),
                                value: m.percent,
                            }))
                        "
                    />
                </div>
            </div>

            <ul class="flex flex-col gap-2 border-t pt-4">
                <li
                    v-for="m in measured"
                    :key="m.id"
                    class="grid grid-cols-[11rem_1fr_auto] items-center gap-3 text-sm"
                >
                    <span
                        class="w-fit rounded-md px-2 py-1 text-xs font-bold text-white"
                        :class="
                            m.status === 'prioritas'
                                ? 'bg-rose-600'
                                : 'bg-emerald-600'
                        "
                        >{{
                            m.status === 'prioritas'
                                ? 'Butuh Perhatian Khusus'
                                : 'Sangat Baik'
                        }}</span
                    >
                    <span class="truncate"
                        >Tingkat pemahaman mahasiswa ·
                        <strong>{{ m.title }}</strong></span
                    >
                    <span
                        class="rounded-md px-2 py-1 text-xs font-semibold tabular-nums"
                        :class="
                            m.percent >= 80
                                ? 'bg-emerald-100 text-emerald-700'
                                : m.percent >= 60
                                  ? 'bg-amber-100 text-amber-700'
                                  : 'bg-rose-100 text-rose-700'
                        "
                        >{{ m.percent }}%</span
                    >
                </li>
            </ul>
        </GlowCard>

        <GlowCard class="md:p-7">
            <div
                class="flex flex-col items-center gap-6 md:flex-row md:items-center md:gap-10"
            >
                <StatRing
                    :value="result.percent"
                    :size="150"
                    :stroke="14"
                    label="Skor pengetahuan"
                    :color="
                        result.is_passed
                            ? 'var(--color-success)'
                            : 'var(--color-warning)'
                    "
                />
                <div
                    class="grid w-full flex-1 gap-3 sm:grid-cols-2 xl:grid-cols-4"
                >
                    <div class="bg-secondary/60 rounded-2xl p-4">
                        <p class="text-muted-foreground text-xs">
                            Skor Pengetahuan
                        </p>
                        <p class="mt-1 text-3xl font-bold tabular-nums">
                            {{ Math.round(result.percent)
                            }}<span class="text-muted-foreground text-lg"
                                >/100</span
                            >
                        </p>
                        <p class="text-muted-foreground text-xs">
                            {{ result.correct }} dari {{ result.total }} soal
                            benar × 4 poin
                        </p>
                    </div>
                    <div class="bg-secondary/60 rounded-2xl p-4">
                        <p class="text-muted-foreground text-xs">
                            Status KKM {{ result.passing_score }}
                        </p>
                        <p
                            class="mt-1 flex items-center gap-1.5 text-lg font-bold"
                            :class="
                                result.is_passed
                                    ? 'text-success'
                                    : 'text-warning'
                            "
                        >
                            <CheckCircle2
                                v-if="result.is_passed"
                                class="size-5"
                            />
                            <XCircle v-else class="size-5" />
                            {{
                                result.is_passed
                                    ? 'Mencapai KKM'
                                    : 'Belum mencapai KKM'
                            }}
                        </p>
                        <p class="text-muted-foreground text-xs">
                            {{
                                result.is_passed
                                    ? 'Jalur cepat: tetap pelajari modul dari soal yang salah.'
                                    : 'Ikuti modul prioritas belajar di bawah.'
                            }}
                        </p>
                    </div>
                    <div class="bg-secondary/60 rounded-2xl p-4">
                        <p class="text-muted-foreground text-xs">
                            Skor Sikap (ASPS)
                        </p>
                        <p
                            v-if="attitude"
                            class="mt-1 text-3xl font-bold tabular-nums"
                        >
                            {{ attitude.score
                            }}<span class="text-muted-foreground text-lg"
                                >/{{ attitude.max }}</span
                            >
                        </p>
                        <p v-else class="mt-1 text-3xl font-bold">-</p>
                        <p class="text-muted-foreground text-xs">
                            Rentang {{ attitude?.min ?? 34 }}–{{
                                attitude?.max ?? 170
                            }}, makin tinggi makin positif
                        </p>
                    </div>
                    <div class="bg-secondary/60 rounded-2xl p-4">
                        <p class="text-muted-foreground text-xs">
                            Durasi Pengerjaan
                        </p>
                        <p
                            class="mt-1 flex items-center gap-1.5 text-lg font-bold"
                        >
                            <Clock class="text-primary size-5" />
                            {{ duration }}
                        </p>
                        <p class="text-muted-foreground text-xs">
                            {{ requiredCount }} materi wajib dipelajari
                        </p>
                    </div>
                </div>
            </div>
        </GlowCard>

        <div class="grid gap-4">
            <GlowCard
                title="Profil Sikap (ASPS)"
                subtitle="Attitude with Standard Precautions Scale, 34 butir skala 1–5"
            >
                <template v-if="attitude">
                    <ProgressBar
                        v-for="dimension in attitude.dimensions"
                        :key="dimension.name"
                        :value="
                            Math.round(
                                ((dimension.score - dimension.min) /
                                    (dimension.max - dimension.min)) *
                                    100,
                            )
                        "
                        :label="`${dimension.name} · ${dimension.score}/${dimension.max}`"
                        color="var(--color-chart-2)"
                    />
                    <p class="text-muted-foreground text-xs">
                        Butir pada dimensi hambatan diskor terbalik, sehingga
                        skor tinggi selalu berarti sikap yang lebih positif.
                        Posisi skor total Anda:
                        <strong class="text-foreground"
                            >{{ attitudePercent }}%</strong
                        >
                        dari rentang skala.
                    </p>
                </template>
                <p v-else class="text-muted-foreground text-sm">
                    Belum ada data sikap.
                </p>
            </GlowCard>
        </div>

        <!-- Langkah berikutnya: menuju rencana belajar adaptif -->
        <section
            id="langkah-berikutnya"
            class="relative scroll-mt-24 overflow-hidden rounded-3xl bg-gradient-to-r from-[#1e88e5] via-[#1565c0] to-[#0b2a5b] p-6 text-white shadow-[0_20px_50px_-20px_rgba(13,71,161,0.8)] md:p-10"
        >
            <div
                class="absolute -top-16 -right-16 size-64 rounded-full bg-white/10 blur-2xl"
                aria-hidden="true"
            ></div>
            <div
                class="relative flex flex-col items-center gap-6 text-center md:flex-row md:text-left"
            >
                <span
                    class="flex size-20 shrink-0 items-center justify-center rounded-3xl bg-white/15 ring-2 ring-white/40"
                >
                    <Sparkles class="size-10" />
                </span>
                <div class="flex-1">
                    <p class="text-2xl font-extrabold md:text-3xl">
                        Langkah Berikutnya
                    </p>
                    <p class="mt-1 text-base text-white/90 md:text-lg">
                        Lihat rencana belajar adaptif Anda: modul yang menjadi
                        prioritas belajar dan modul yang sudah Anda kuasai.
                    </p>
                </div>
                <span class="relative shrink-0">
                    <span
                        class="absolute inset-0 animate-ping rounded-2xl bg-white/50"
                        aria-hidden="true"
                    ></span>
                    <Link
                        :href="preTestPlan()"
                        class="relative inline-flex h-16 items-center gap-3 rounded-2xl bg-white px-8 text-xl font-extrabold tracking-wide text-[#0d47a1] shadow-[0_0_0_6px_rgba(255,255,255,0.3),0_12px_30px_-8px_rgba(0,0,0,0.5)] transition hover:scale-105 hover:bg-amber-300 md:h-20 md:px-12 md:text-2xl"
                    >
                        LANGKAH BERIKUTNYA <ArrowRight class="size-7" />
                    </Link>
                </span>
            </div>
        </section>
    </div>
</template>
