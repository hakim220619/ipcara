<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowRight,
    BookOpen,
    CheckCircle2,
    Layers,
    Route,
    Target,
} from '@lucide/vue';
import { computed } from 'vue';
import GlowCard from '@/components/seruni-ipc/GlowCard.vue';
import ModuleLogo from '@/components/seruni-ipc/ModuleLogo.vue';
import { Button } from '@/components/ui/button';
import { index as materiIndex, show as materiShow } from '@/routes/materi';
import {
    plan as preTestPlan,
    result as preTestResult,
} from '@/routes/pre-test';

/**
 * Rencana belajar adaptif: langkah setelah melihat hasil pre-test.
 */
type Module = {
    id: number;
    code: string;
    title: string;
    status: 'prioritas' | 'dikuasai' | 'pelengkap' | 'tidak_diukur';
    correct: number | null;
    total: number | null;
    priority: number | null;
    material: { title: string; slug: string } | null;
};

const props = defineProps<{
    modules: Module[];
    next: { title: string; slug: string } | null;
    isPassed: boolean;
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Rencana Belajar', href: preTestPlan() }],
    },
});

const byStatus = (status: Module['status']) =>
    computed(() =>
        props.modules
            .filter((m) => m.status === status)
            .sort((a, b) => (a.priority ?? 99) - (b.priority ?? 99)),
    );
const prioritas = byStatus('prioritas');
const dikuasai = byStatus('dikuasai');
const pelengkap = byStatus('pelengkap');
</script>

<template>
    <Head title="Rencana Belajar" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-8">
        <div class="flex flex-col gap-2">
            <span
                class="inline-flex w-fit items-center gap-1.5 rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700"
            >
                <Route class="size-3.5" /> Langkah Berikutnya
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight md:text-4xl">
                Rencana Belajar Adaptif
            </h1>
            <p class="text-muted-foreground text-base md:text-lg">
                Berdasarkan dari jawaban pre-test Anda.
                <template v-if="isPassed">
                    Skor Anda sudah mencapai KKM, tetapi modul dengan jawaban
                    salah tetap perlu dipelajari.</template
                >
            </p>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <!-- Prioritas belajar -->
            <section
                class="flex flex-col gap-4 rounded-3xl border-2 border-rose-300 bg-gradient-to-b from-rose-50 to-white p-5 shadow-sm md:p-7"
            >
                <div class="flex items-center justify-between gap-3">
                    <h2
                        class="flex items-center gap-3 text-2xl font-extrabold tracking-wide text-rose-600 md:text-3xl"
                    >
                        <span
                            class="flex size-12 items-center justify-center rounded-2xl bg-rose-500 text-white shadow-md"
                            ><Target class="size-7"
                        /></span>
                        PRIORITAS BELAJAR
                    </h2>
                    <span
                        class="rounded-full bg-rose-500 px-4 py-1 text-xl font-bold text-white"
                        >{{ prioritas.length }}</span
                    >
                </div>
                <p class="text-base text-slate-600">
                    Ada jawaban salah pada modul ini. Baca ringkasan materi,
                    lalu selesaikan 2 latihan soal (pengertian + kasus).
                </p>
                <ul class="flex flex-col gap-3">
                    <li
                        v-for="module in prioritas"
                        :key="module.id"
                        class="flex items-center gap-4 rounded-2xl border border-rose-200 bg-white p-3 shadow-sm md:p-4"
                    >
                        <ModuleLogo :code="module.code" :size="60" />
                        <div class="min-w-0 flex-1">
                            <p class="text-lg leading-snug font-bold">
                                {{ module.title }}
                            </p>
                            <p
                                v-if="module.total"
                                class="text-muted-foreground text-sm"
                            >
                                {{ module.correct }} dari
                                {{ module.total }} soal benar
                            </p>
                        </div>
                        <Button
                            v-if="module.material"
                            class="shrink-0 rounded-xl bg-rose-500 text-white hover:bg-rose-600"
                            as-child
                        >
                            <Link :href="materiShow(module.material.slug)"
                                >Pelajari <ArrowRight
                            /></Link>
                        </Button>
                    </li>
                    <li
                        v-if="!prioritas.length"
                        class="rounded-2xl bg-white p-4 text-base text-slate-500"
                    >
                        Tidak ada modul prioritas. Semua soal pre-test dijawab
                        benar.
                    </li>
                </ul>
            </section>

            <!-- Sudah dikuasai -->
            <section
                class="flex flex-col gap-4 rounded-3xl border-2 border-emerald-300 bg-gradient-to-b from-emerald-50 to-white p-5 shadow-sm md:p-7"
            >
                <div class="flex items-center justify-between gap-3">
                    <h2
                        class="flex items-center gap-3 text-2xl font-extrabold tracking-wide text-emerald-600 md:text-3xl"
                    >
                        <span
                            class="flex size-12 items-center justify-center rounded-2xl bg-emerald-500 text-white shadow-md"
                            ><CheckCircle2 class="size-7"
                        /></span>
                        SUDAH DIKUASAI
                    </h2>
                    <span
                        class="rounded-full bg-emerald-500 px-4 py-1 text-xl font-bold text-white"
                        >{{ dikuasai.length }}</span
                    >
                </div>
                <p class="text-base text-slate-600">
                    Semua soal modul ini dijawab benar. Ringkasan materi tetap
                    bisa dibaca sebagai penguatan.
                </p>
                <ul class="flex flex-col gap-3">
                    <li
                        v-for="module in dikuasai"
                        :key="module.id"
                        class="flex items-center gap-4 rounded-2xl border border-emerald-200 bg-white p-3 shadow-sm md:p-4"
                    >
                        <ModuleLogo :code="module.code" :size="60" />
                        <div class="min-w-0 flex-1">
                            <p class="text-lg leading-snug font-bold">
                                {{ module.title }}
                            </p>
                            <p
                                v-if="module.total"
                                class="text-muted-foreground text-sm"
                            >
                                {{ module.correct }} dari
                                {{ module.total }} soal benar
                            </p>
                        </div>
                        <Button
                            v-if="module.material"
                            variant="outline"
                            class="shrink-0 rounded-xl border-emerald-300 text-emerald-700 hover:bg-emerald-50"
                            as-child
                        >
                            <Link :href="materiShow(module.material.slug)"
                                >Baca</Link
                            >
                        </Button>
                    </li>
                    <li
                        v-if="!dikuasai.length"
                        class="rounded-2xl bg-white p-4 text-base text-slate-500"
                    >
                        Belum ada modul yang dikuasai penuh. Ikuti modul
                        prioritas terlebih dahulu.
                    </li>
                </ul>
            </section>
        </div>

        <!-- Materi wajib pelengkap -->
        <GlowCard v-if="pelengkap.length" class="gap-4 md:p-7">
            <div class="flex items-center justify-between gap-3">
                <h2
                    class="flex items-center gap-3 text-xl font-extrabold tracking-wide text-sky-700 md:text-2xl"
                >
                    <span
                        class="flex size-10 items-center justify-center rounded-xl bg-sky-500 text-white"
                        ><Layers class="size-6"
                    /></span>
                    MATERI WAJIB PELENGKAP
                </h2>
                <span
                    class="rounded-full bg-sky-500 px-3 py-0.5 text-lg font-bold text-white"
                    >{{ pelengkap.length }}</span
                >
            </div>
            <p class="text-base text-slate-600">
                Wajib dipelajari, karena termasuk komponen PPI
            </p>
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <Link
                    v-for="module in pelengkap"
                    :key="module.id"
                    :href="
                        module.material
                            ? materiShow(module.material.slug)
                            : materiIndex()
                    "
                    class="flex items-center gap-3 rounded-2xl border border-sky-200 bg-white p-3 transition hover:border-sky-400 hover:shadow-md"
                >
                    <ModuleLogo :code="module.code" :size="52" />
                    <span class="min-w-0">
                        <span class="block text-base leading-snug font-bold">{{
                            module.title
                        }}</span>
                    </span>
                </Link>
            </div>
        </GlowCard>

        <div
            class="flex flex-col-reverse items-stretch justify-between gap-3 sm:flex-row sm:items-center"
        >
            <Button variant="outline" size="lg" class="rounded-xl" as-child>
                <Link :href="preTestResult()"
                    ><ArrowLeft /> Kembali ke Hasil Pre-Test</Link
                >
            </Button>
            <div class="flex flex-col gap-3 sm:flex-row">
                <Button variant="outline" size="lg" class="rounded-xl" as-child>
                    <Link :href="materiIndex()"
                        ><BookOpen /> Lihat Semua Materi</Link
                    >
                </Button>
                <Button
                    v-if="next"
                    size="lg"
                    class="h-12 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 px-8 text-lg font-bold text-white shadow-lg hover:brightness-110"
                    as-child
                >
                    <Link :href="materiShow(next.slug)"
                        >Mulai Belajar <ArrowRight class="size-5"
                    /></Link>
                </Button>
            </div>
        </div>
    </div>
</template>
