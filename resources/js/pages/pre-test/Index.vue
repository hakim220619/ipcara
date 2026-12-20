<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    BookLock,
    ClipboardCheck,
    Clock,
    ListChecks,
    PlayCircle,
} from '@lucide/vue';
import { ref } from 'vue';
import GlowCard from '@/components/seruni-ipc/GlowCard.vue';
import { Button } from '@/components/ui/button';
import {
    index as preTestIndex,
    start as preTestStart,
    take as preTestTake,
} from '@/routes/pre-test';

defineProps<{
    test: {
        title: string;
        description: string | null;
        duration_minutes: number | null;
        passing_score: number;
        question_count: number;
        knowledge_count: number;
        attitude_count: number;
        topics: { code: string; title: string; total: number }[];
        supplementary: { code: string; title: string }[];
    };
    inProgress: boolean;
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Pre-Test', href: preTestIndex() }],
    },
});

const starting = ref(false);

function start() {
    router.post(
        preTestStart.url(),
        {},
        {
            onStart: () => (starting.value = true),
            onFinish: () => (starting.value = false),
        },
    );
}

const rules = [
    {
        title: 'Kerjakan sendiri',
        text: 'Jawab tanpa membuka materi, catatan, atau bantuan orang lain.',
    },
    {
        title: 'Bagian I · Pengetahuan',
        text: 'Pilih satu jawaban yang paling tepat (A–D). Setiap jawaban benar bernilai 4 poin.',
    },
    {
        title: 'Bagian II · Sikap',
        text: 'Pilih angka 1–5 sesuai pendapat Anda, dari "Sangat Tidak Setuju" sampai "Sangat Setuju". Tidak ada jawaban benar atau salah.',
    },
    {
        title: 'Boleh diubah',
        text: 'Anda bisa berpindah soal dan mengganti jawaban selama belum menekan "Kirim".',
    },
    {
        title: 'Perhatikan waktu',
        text: 'Jawaban terkirim otomatis ketika waktu habis.',
    },
    {
        title: 'Hanya sekali',
        text: 'Pre-test hanya dapat dikerjakan satu kali.',
    },
];
</script>

<template>
    <Head title="Pre-Test" />

    <div class="bg-grid-glow flex flex-1 flex-col gap-5 p-4 md:p-6">
        <section
            class="from-primary relative overflow-hidden rounded-3xl bg-gradient-to-br to-[hsl(212_90%_45%)] p-6 text-white shadow-[0_24px_60px_-28px_rgba(15,64,107,0.6)] md:p-8"
        >
            <div
                class="absolute -top-16 -right-16 size-56 rounded-full bg-white/10 blur-2xl"
                aria-hidden="true"
            ></div>
            <div class="relative flex flex-col gap-4 md:max-w-2xl">
                <span
                    class="inline-flex w-fit items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-xs font-medium"
                >
                    <ClipboardCheck class="size-3.5" /> Langkah 1 dari 3
                </span>
                <h1
                    class="text-4xl leading-tight font-extrabold tracking-tight md:text-6xl"
                >
                    {{ test.title }}
                </h1>
                <p class="text-base text-white/90 md:text-lg">
                    {{ test.description }}
                </p>
                <div class="flex flex-wrap gap-3">
                    <Button
                        v-if="inProgress"
                        size="lg"
                        variant="secondary"
                        class="h-14 rounded-2xl px-8 text-lg font-bold shadow-lg md:h-16 md:px-10 md:text-xl [&_svg]:size-6!"
                        as-child
                    >
                        <Link :href="preTestTake()">
                            <PlayCircle /> Lanjutkan Pre-Test
                        </Link>
                    </Button>
                    <Button
                        v-else
                        size="lg"
                        variant="secondary"
                        class="h-14 rounded-2xl px-8 text-lg font-bold shadow-lg md:h-16 md:px-10 md:text-xl [&_svg]:size-6!"
                        :disabled="starting"
                        @click="start"
                    >
                        <PlayCircle /> Mulai Pre-Test
                    </Button>
                </div>
            </div>
        </section>

        <div class="grid gap-4 sm:grid-cols-2">
            <GlowCard>
                <div class="flex items-center gap-3">
                    <div
                        class="bg-accent text-primary flex size-11 items-center justify-center rounded-xl"
                    >
                        <ListChecks class="size-5" />
                    </div>
                    <div>
                        <p class="text-2xl font-bold">
                            {{ test.knowledge_count }}
                            <span class="text-muted-foreground text-base"
                                >+ {{ test.attitude_count }}</span
                            >
                        </p>
                        <p class="text-muted-foreground text-xs">
                            Soal pengetahuan + pernyataan sikap
                        </p>
                    </div>
                </div>
            </GlowCard>
            <GlowCard>
                <div class="flex items-center gap-3">
                    <div
                        class="bg-accent text-primary flex size-11 items-center justify-center rounded-xl"
                    >
                        <Clock class="size-5" />
                    </div>
                    <div>
                        <p class="text-2xl font-bold">
                            {{ test.duration_minutes ?? '-' }}
                        </p>
                        <p class="text-muted-foreground text-xs">Menit</p>
                    </div>
                </div>
            </GlowCard>
        </div>

        <div
            class="border-primary/30 bg-accent text-accent-foreground flex items-start gap-3 rounded-2xl border p-4 md:p-5"
        >
            <BookLock class="text-primary mt-0.5 size-6 shrink-0" />
            <p class="text-base leading-relaxed">
                <strong
                    >Materi Belajar dan Latihan Soal akan muncul setelah Anda
                    menyelesaikan pre-test.</strong
                >
                Hasil pre-test menentukan materi mana yang perlu Anda pelajari
                lebih dulu.
            </p>
        </div>

        <GlowCard title="Petunjuk Pengerjaan" class="md:p-7">
            <ol class="flex flex-col gap-5">
                <li
                    v-for="(rule, i) in rules"
                    :key="rule.title"
                    class="flex items-start gap-4"
                >
                    <span
                        class="bg-primary text-primary-foreground flex size-9 shrink-0 items-center justify-center rounded-full text-base font-bold"
                        >{{ i + 1 }}</span
                    >
                    <span class="flex flex-col gap-0.5">
                        <span class="text-base font-semibold">{{
                            rule.title
                        }}</span>
                        <span
                            class="text-muted-foreground text-base leading-relaxed"
                            >{{ rule.text }}</span
                        >
                    </span>
                </li>
            </ol>
            <p class="bg-secondary/60 rounded-xl p-4 text-base leading-relaxed">
                Setelah selesai, Anda akan melihat skor pengetahuan (KKM
                {{ test.passing_score }}) dan skor sikap. Setiap komponen dengan
                jawaban salah menjadi prioritas belajar Anda.
            </p>
        </GlowCard>
    </div>
</template>
