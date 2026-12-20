<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { Check, ClipboardCheck, Lock, PlayCircle, Trophy } from '@lucide/vue';
import { computed } from 'vue';
import ModuleLogo from '@/components/seruni-ipc/ModuleLogo.vue';
import { moduleGradient, moduleSoft, moduleTheme } from '@/lib/moduleTheme';
import { index as materiIndex, show as materiShow } from '@/routes/materi';
import { start as practiceStart } from '@/routes/materi/latihan';
import {
    index as postTestIndex,
    result as postTestResult,
} from '@/routes/post-test';

type MaterialItem = {
    id: number;
    title: string;
    slug: string;
    type: 'teks' | 'video' | 'kasus';
    status: 'belum' | 'sedang' | 'selesai';
    has_practice: boolean;
    mastery: 'belum' | 'penguatan' | 'remedial' | 'mastery';
    recommended: boolean;
};

type TopicItem = {
    id: number;
    code: string;
    title: string;
    description: string | null;
    recommended: boolean;
    supplementary: boolean;
    category: 'rendah' | 'sedang' | 'tinggi' | null;
    materials: MaterialItem[];
};

const props = defineProps<{
    topics: TopicItem[];
    postTest: {
        completed: number;
        total: number;
        unlocked: boolean;
        done: boolean;
    };
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Materi Belajar', href: materiIndex() }],
    },
});

const page = usePage();
const firstName = computed(
    () => page.props.auth.user?.name?.split(' ')[0] ?? 'Mahasiswa',
);

const overallPercent = computed(() =>
    props.postTest.total
        ? Math.round((props.postTest.completed / props.postTest.total) * 100)
        : 0,
);

// Materi berikutnya: utamakan rekomendasi yang belum selesai, lalu urutan topik.
const nextMaterial = computed(() => {
    const all = props.topics.flatMap((t) => t.materials);
    const pending = all.filter((m) => !isDone(m));

    return (
        pending.find((m) => m.status !== 'belum') ??
        pending.find((m) => m.recommended) ??
        props.topics
            .filter((t) => t.recommended)
            .flatMap((t) => t.materials)
            .find((m) => !isDone(m)) ??
        pending[0] ??
        null
    );
});

// Materi tuntas bila sudah dibaca dan (bila ada latihan) mencapai mastery.
function isDone(m: MaterialItem) {
    return (
        m.status === 'selesai' && (!m.has_practice || m.mastery === 'mastery')
    );
}

const practiceNote: Record<MaterialItem['mastery'], string> = {
    belum: 'lanjutkan ke latihan',
    penguatan: 'perlu penguatan',
    remedial: 'perlu remedial',
    mastery: 'mastery',
};

function topicDone(topic: TopicItem) {
    return topic.materials.filter(isDone).length;
}

function startPractice(slug: string) {
    router.post(practiceStart.url(slug));
}

// Kategori hasil pre-test (adaptive learning); modul tanpa soal langsung = materi wajib pelengkap.
const pelengkapMeta = {
    label: 'Wajib pelengkap',
    class: 'bg-sky-500/10 text-sky-600 dark:text-sky-400',
};
const badge = (topic: TopicItem) =>
    topic.category
        ? categoryMeta[topic.category]
        : topic.supplementary && topic.recommended
          ? pelengkapMeta
          : null;
const categoryMeta = {
    rendah: {
        label: 'Prioritas belajar',
        class: 'bg-rose-500/10 text-rose-600 dark:text-rose-400',
    },
    sedang: {
        label: 'Perlu penguatan',
        class: 'bg-amber-500/15 text-amber-600 dark:text-amber-400',
    },
    tinggi: {
        label: 'Sudah dikuasai',
        class: 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400',
    },
};
</script>

<template>
    <Head title="Materi Belajar" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <!-- Sapaan + progres keseluruhan -->
        <section
            class="from-primary relative overflow-hidden rounded-3xl bg-gradient-to-br to-[hsl(212_90%_45%)] p-6 text-white md:p-8"
        >
            <div
                class="absolute -top-20 -right-16 size-64 rounded-full bg-white/10 blur-2xl"
                aria-hidden="true"
            ></div>
            <div
                class="relative flex flex-col gap-6 md:flex-row md:items-center md:justify-between"
            >
                <div class="flex flex-col gap-3">
                    <p class="text-sm text-white/80">Halo, {{ firstName }}</p>
                    <h1 class="text-2xl font-bold tracking-tight md:text-3xl">
                        <template v-if="postTest.done"
                            >Hebat, perjalanan belajarmu tuntas!</template
                        >
                        <template v-else-if="postTest.unlocked"
                            >Semua materi wajib tuntas. Saatnya
                            post-test!</template
                        >
                        <template v-else-if="postTest.completed === 0"
                            >Yuk, mulai belajar hari ini!</template
                        >
                        <template v-else>Ayo lanjutkan belajarmu!</template>
                    </h1>

                    <div class="flex flex-wrap gap-3">
                        <Link
                            v-if="postTest.done"
                            :href="postTestResult()"
                            class="text-primary inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold shadow-lg transition hover:-translate-y-0.5"
                        >
                            <Trophy class="size-4" /> Lihat hasil post-test
                        </Link>
                        <Link
                            v-else-if="postTest.unlocked"
                            :href="postTestIndex()"
                            class="text-primary inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold shadow-lg transition hover:-translate-y-0.5"
                        >
                            <ClipboardCheck class="size-4" /> Kerjakan post-test
                        </Link>
                        <Link
                            v-else-if="nextMaterial"
                            :href="materiShow(nextMaterial.slug)"
                            class="text-primary inline-flex max-w-full items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold shadow-lg transition hover:-translate-y-0.5"
                        >
                            <PlayCircle class="size-4 shrink-0" />
                            <span class="truncate"
                                >{{
                                    postTest.completed ? 'Lanjutkan' : 'Mulai'
                                }}: {{ nextMaterial.title }}</span
                            >
                        </Link>
                    </div>
                </div>

                <div
                    class="flex shrink-0 items-center gap-4 rounded-2xl bg-white/10 p-4 backdrop-blur"
                >
                    <div class="relative size-20">
                        <svg viewBox="0 0 36 36" class="size-20 -rotate-90">
                            <circle
                                cx="18"
                                cy="18"
                                r="15.5"
                                fill="none"
                                stroke="rgb(255 255 255 / 0.2)"
                                stroke-width="3"
                            />
                            <circle
                                cx="18"
                                cy="18"
                                r="15.5"
                                fill="none"
                                stroke="white"
                                stroke-width="3"
                                stroke-linecap="round"
                                :stroke-dasharray="`${overallPercent * 0.974} 100`"
                                class="transition-[stroke-dasharray] duration-700"
                            />
                        </svg>
                        <span
                            class="absolute inset-0 flex items-center justify-center text-lg font-bold tabular-nums"
                            >{{ overallPercent }}%</span
                        >
                    </div>
                    <div class="text-sm">
                        <p class="font-semibold">
                            {{ postTest.completed }} / {{ postTest.total }}
                        </p>
                        <p class="text-white/75">materi wajib tuntas</p>
                        <p
                            v-if="!postTest.unlocked"
                            class="mt-1 inline-flex items-center gap-1 text-xs text-white/75"
                        >
                            <Lock class="size-3" /> Post-test terbuka di 100%
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Rekomendasi pembelajaran: kartu modul -->
        <section class="flex flex-col gap-3">
            <div>
                <h2 class="text-xl font-bold">Rekomendasi Pembelajaran Anda</h2>
                <p class="text-muted-foreground text-sm">
                    Urutan disesuaikan dengan hasil pre-test: modul prioritas,
                    lalu materi wajib pelengkap.
                </p>
            </div>
            <div
                class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5"
            >
                <article
                    v-for="(topic, ti) in topics"
                    :key="topic.id"
                    class="glow-card group relative flex flex-col items-center gap-3 overflow-hidden rounded-2xl border-2 p-4 pt-5 text-center transition hover:-translate-y-0.5 hover:shadow-lg"
                    :style="{
                        background: `linear-gradient(180deg, ${moduleSoft(topic.code, 22)}, white 62%)`,
                    }"
                    :class="
                        topic.category === 'rendah'
                            ? 'border-rose-300'
                            : topic.supplementary && topic.recommended
                              ? 'border-sky-300'
                              : 'border-slate-200'
                    "
                >
                    <span
                        class="absolute inset-x-0 top-0 h-1.5"
                        :style="{ background: moduleGradient(topic.code) }"
                        aria-hidden="true"
                    ></span>
                    <div class="flex min-h-5 w-full items-start justify-end">
                        <span
                            v-if="
                                topicDone(topic) === topic.materials.length &&
                                topic.materials.length
                            "
                            class="text-success inline-flex items-center gap-0.5 text-[11px] font-semibold"
                            ><Check class="size-3" /> Tuntas</span
                        >
                        <span
                            v-else-if="badge(topic)"
                            class="rounded-full px-1.5 py-0.5 text-[10px] font-semibold"
                            :class="badge(topic)?.class"
                            >{{ badge(topic)?.label }}</span
                        >
                    </div>
                    <ModuleLogo
                        :code="topic.code"
                        :size="76"
                        :title="topic.title"
                        class="drop-shadow-[0_6px_10px_rgba(30,136,229,0.25)] transition group-hover:scale-105"
                    />
                    <h3
                        class="min-h-10 text-sm leading-tight font-extrabold"
                        :style="{ color: moduleTheme(topic.code).to }"
                    >
                        {{ topic.title }}
                    </h3>
                    <div
                        v-if="topic.materials[0]"
                        class="mt-auto grid w-full grid-cols-2 gap-1.5"
                    >
                        <Link
                            :href="materiShow(topic.materials[0].slug)"
                            class="rounded-lg px-1.5 py-1.5 text-[11px] font-semibold text-white shadow-sm transition hover:brightness-110"
                            :style="{ background: moduleGradient(topic.code) }"
                            >Materi Modul</Link
                        >
                        <button
                            type="button"
                            class="rounded-lg px-1.5 py-1.5 text-[11px] font-semibold transition"
                            :class="
                                topic.materials[0].status === 'selesai' &&
                                topic.materials[0].has_practice
                                    ? 'bg-white shadow-sm hover:brightness-95'
                                    : 'cursor-not-allowed bg-slate-100 text-slate-400'
                            "
                            :style="
                                topic.materials[0].status === 'selesai' &&
                                topic.materials[0].has_practice
                                    ? {
                                          color: moduleTheme(topic.code).to,
                                          boxShadow: `inset 0 0 0 1.5px ${moduleTheme(topic.code).from}`,
                                      }
                                    : undefined
                            "
                            :disabled="
                                topic.materials[0].status !== 'selesai' ||
                                !topic.materials[0].has_practice
                            "
                            :title="
                                topic.materials[0].status === 'selesai'
                                    ? practiceNote[topic.materials[0].mastery]
                                    : 'Baca materi modul terlebih dahulu'
                            "
                            @click="startPractice(topic.materials[0].slug)"
                        >
                            Latihan Soal
                        </button>
                    </div>
                </article>
            </div>
        </section>

        <div
            v-if="!topics.length"
            class="bg-card text-muted-foreground rounded-2xl border p-8 text-center text-sm"
        >
            Belum ada materi. Silakan cek kembali nanti.
        </div>
    </div>
</template>
