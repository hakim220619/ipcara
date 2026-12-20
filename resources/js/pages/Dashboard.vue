<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    ArrowRight,
    BookOpenCheck,
    CheckCircle2,
    ClipboardCheck,
    Lock,
    Trophy,
} from '@lucide/vue';
import { computed } from 'vue';
import ModuleLogo from '@/components/seruni-ipc/ModuleLogo.vue';
import StatRing from '@/components/seruni-ipc/StatRing.vue';
import { moduleSoft, moduleTheme } from '@/lib/moduleTheme';
import { dashboard } from '@/routes';
import { index as materiIndex, show as materiShow } from '@/routes/materi';
import {
    index as postTestIndex,
    result as postTestResult,
} from '@/routes/post-test';
import { result as preTestResult } from '@/routes/pre-test';

type Status = 'belum' | 'latihan' | 'tuntas';

const props = defineProps<{
    preTest: { score: number; is_passed: boolean } | null;
    postTest: { score: number | null; is_passed: boolean; unlocked: boolean };
    progress: { completed: number; total: number };
    materials: {
        title: string;
        slug: string;
        code: string | null;
        status: Status;
    }[];
    nextMaterial: { title: string; slug: string } | null;
}>();

defineOptions({
    layout: { breadcrumbs: [{ title: 'Dashboard', href: dashboard() }] },
});

const page = usePage();
const firstName = computed(() => page.props.auth.user.name.split(' ')[0]);
const percent = computed(() =>
    props.progress.total
        ? Math.round((props.progress.completed / props.progress.total) * 100)
        : 0,
);

// Satu ajakan utama sesuai tahap belajar.
const cta = computed(() => {
    if (props.postTest.score !== null)
        return { label: 'Lihat Hasil Post-Test', href: postTestResult() };
    if (props.postTest.unlocked)
        return { label: 'Kerjakan Post-Test', href: postTestIndex() };
    if (props.nextMaterial)
        return {
            label: `Lanjutkan: ${props.nextMaterial.title}`,
            href: materiShow(props.nextMaterial.slug),
        };
    return { label: 'Buka Materi Belajar', href: materiIndex() };
});

const statusMeta: Record<Status, { label: string; class: string }> = {
    belum: { label: 'Belum dibaca', class: 'bg-slate-100 text-slate-500' },
    latihan: {
        label: 'Kerjakan latihan',
        class: 'bg-amber-100 text-amber-700',
    },
    tuntas: { label: 'Tuntas', class: 'bg-emerald-100 text-emerald-700' },
};
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-8">
        <!-- Sapaan + progres -->
        <section
            class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#1e88e5] via-[#1565c0] to-[#0b2a5b] p-6 text-white shadow-lg md:p-8"
        >
            <div
                class="absolute -top-20 -right-16 size-72 rounded-full bg-white/10 blur-2xl"
                aria-hidden="true"
            ></div>
            <div
                class="relative flex flex-col items-center gap-6 text-center md:flex-row md:text-left"
            >
                <div class="flex flex-1 flex-col gap-4">
                    <div>
                        <p class="text-lg text-white/80">
                            Halo, {{ firstName }}!
                        </p>
                        <h1
                            class="text-3xl font-extrabold tracking-tight md:text-4xl"
                        >
                            Ayo lanjutkan belajar PPI
                        </h1>
                    </div>
                    <Link
                        :href="cta.href"
                        class="inline-flex w-fit items-center gap-2 self-center rounded-2xl bg-white px-6 py-3.5 text-base font-bold text-[#0d47a1] shadow-lg transition hover:scale-[1.02] hover:bg-amber-300 md:self-start md:text-lg"
                    >
                        {{ cta.label }} <ArrowRight class="size-5" />
                    </Link>
                </div>
                <div class="flex flex-col items-center gap-1">
                    <StatRing
                        :value="percent"
                        :size="130"
                        :stroke="12"
                        color="#ffffff"
                    />
                    <p class="text-sm text-white/85">
                        {{ progress.completed }} dari
                        {{ progress.total }} materi tuntas
                    </p>
                </div>
            </div>
        </section>

        <!-- Tiga angka utama -->
        <section class="grid gap-4 sm:grid-cols-3">
            <Link
                :href="preTestResult()"
                class="flex items-center gap-4 rounded-2xl border-2 border-sky-200 bg-white p-5 transition hover:shadow-md"
            >
                <span
                    class="flex size-14 items-center justify-center rounded-2xl bg-sky-100 text-sky-600"
                    ><ClipboardCheck class="size-7"
                /></span>
                <span>
                    <span class="block text-3xl font-extrabold">{{
                        preTest ? Math.round(preTest.score) : '-'
                    }}</span>
                    <span class="text-muted-foreground text-sm"
                        >Skor Pre-Test</span
                    >
                </span>
            </Link>
            <Link
                :href="materiIndex()"
                class="flex items-center gap-4 rounded-2xl border-2 border-emerald-200 bg-white p-5 transition hover:shadow-md"
            >
                <span
                    class="flex size-14 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600"
                    ><BookOpenCheck class="size-7"
                /></span>
                <span>
                    <span class="block text-3xl font-extrabold"
                        >{{ progress.completed
                        }}<span class="text-muted-foreground text-lg"
                            >/{{ progress.total }}</span
                        ></span
                    >
                    <span class="text-muted-foreground text-sm"
                        >Materi Tuntas</span
                    >
                </span>
            </Link>
            <Link
                :href="
                    postTest.score !== null ? postTestResult() : postTestIndex()
                "
                class="flex items-center gap-4 rounded-2xl border-2 border-violet-200 bg-white p-5 transition hover:shadow-md"
            >
                <span
                    class="flex size-14 items-center justify-center rounded-2xl bg-violet-100 text-violet-600"
                >
                    <Trophy v-if="postTest.score !== null" class="size-7" />
                    <Lock v-else-if="!postTest.unlocked" class="size-7" />
                    <ClipboardCheck v-else class="size-7" />
                </span>
                <span>
                    <span class="block text-3xl font-extrabold">{{
                        postTest.score !== null
                            ? Math.round(postTest.score)
                            : postTest.unlocked
                              ? 'Siap'
                              : '-'
                    }}</span>
                    <span class="text-muted-foreground text-sm">{{
                        postTest.unlocked || postTest.score !== null
                            ? 'Skor Post-Test'
                            : 'Post-Test terkunci'
                    }}</span>
                </span>
            </Link>
        </section>

        <!-- Materi wajib -->
        <section class="flex flex-col gap-3">
            <div class="flex items-end justify-between gap-3">
                <h2 class="text-xl font-bold">Materi Wajib Anda</h2>
                <Link
                    :href="materiIndex()"
                    class="text-sm font-semibold text-sky-600 hover:underline"
                    >Lihat semua</Link
                >
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <Link
                    v-for="m in materials"
                    :key="m.slug"
                    :href="materiShow(m.slug)"
                    class="flex items-center gap-4 rounded-2xl border-2 bg-white p-3 transition hover:-translate-y-0.5 hover:shadow-md"
                    :style="{
                        borderColor: moduleSoft(m.code, 40),
                        background: `linear-gradient(90deg, ${moduleSoft(m.code, 14)}, white 60%)`,
                    }"
                >
                    <ModuleLogo v-if="m.code" :code="m.code" :size="52" />
                    <span
                        class="min-w-0 flex-1 text-base leading-snug font-bold"
                        :style="{ color: moduleTheme(m.code).to }"
                        >{{ m.title }}</span
                    >
                    <span
                        class="flex shrink-0 items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold"
                        :class="statusMeta[m.status].class"
                    >
                        <CheckCircle2
                            v-if="m.status === 'tuntas'"
                            class="size-3.5"
                        />
                        {{ statusMeta[m.status].label }}
                    </span>
                </Link>
            </div>
            <p
                v-if="!materials.length"
                class="text-muted-foreground rounded-2xl bg-white p-5 text-center"
            >
                Semua materi sudah dikuasai. Silakan buka Materi Belajar untuk
                penguatan.
            </p>
        </section>
    </div>
</template>
