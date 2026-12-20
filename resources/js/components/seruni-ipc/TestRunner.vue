<script lang="ts">
export type TestQuestion = {
    id: number;
    /** pengetahuan = pilihan ganda (Bagian I), sikap = skala ASPS 1–5 (Bagian II). */
    type?: 'pengetahuan' | 'sikap';
    text: string;
    topic: string | null;
    options: { id: number; label: string; text: string }[];
};
</script>

<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight, Clock, Flag, Send } from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import GlowCard from '@/components/seruni-ipc/GlowCard.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';

const props = defineProps<{
    attemptId: number;
    title: string;
    deadline: string | null;
    questions: TestQuestion[];
    /** Nama tes untuk teks dialog, mis. "pre-test". */
    label: string;
    submitUrl: string;
}>();

const storageKey = `seruni-ipc:${props.label}:${props.attemptId}`;
const answers = ref<Record<number, number>>({});
const current = ref(0);
const confirmOpen = ref(false);
const submitting = ref(false);
const now = ref(Date.now());
let timer: ReturnType<typeof setInterval> | undefined;

try {
    const saved = localStorage.getItem(storageKey);
    if (saved) answers.value = JSON.parse(saved);
} catch {
    answers.value = {};
}

watch(
    answers,
    (value) => {
        try {
            localStorage.setItem(storageKey, JSON.stringify(value));
        } catch {
            // Penyimpanan draf hanya pelengkap.
        }
    },
    { deep: true },
);

// Soal yang ditandai "Ragu-ragu" untuk diperiksa lagi sebelum dikirim.
const flagKey = `${storageKey}:ragu`;
const flagged = ref<Record<number, boolean>>({});
try {
    const saved = localStorage.getItem(flagKey);
    if (saved) flagged.value = JSON.parse(saved);
} catch {
    flagged.value = {};
}
watch(
    flagged,
    (value) => {
        try {
            localStorage.setItem(flagKey, JSON.stringify(value));
        } catch {
            // Penyimpanan draf hanya pelengkap.
        }
    },
    { deep: true },
);
function toggleFlag() {
    const id = question.value.id;
    flagged.value = { ...flagged.value, [id]: !flagged.value[id] };
}
const flaggedCount = computed(
    () => props.questions.filter((q) => flagged.value[q.id]).length,
);

const question = computed(() => props.questions[current.value]);
const isAttitude = (q: TestQuestion) => q.type === 'sikap';

// Bagian instrumen: I = pengetahuan, II = sikap ASPS. Nomor soal dihitung per bagian.
const sections = computed(() => {
    const groups = [
        {
            key: 'pengetahuan',
            title: 'Bagian I · Pengetahuan',
            items: [] as { q: TestQuestion; index: number }[],
        },
        {
            key: 'sikap',
            title: 'Bagian II · Sikap (ASPS)',
            items: [] as { q: TestQuestion; index: number }[],
        },
    ];
    props.questions.forEach((q, index) =>
        groups[isAttitude(q) ? 1 : 0].items.push({ q, index }),
    );
    return groups.filter((g) => g.items.length > 0);
});
const position = computed(() => {
    const section = sections.value.find((g) =>
        g.items.some((i) => i.index === current.value),
    );
    return {
        title: sections.value.length > 1 ? section?.title : null,
        number:
            (section?.items.findIndex((i) => i.index === current.value) ?? 0) +
            1,
        total: section?.items.length ?? props.questions.length,
    };
});
const answeredCount = computed(
    () => props.questions.filter((q) => answers.value[q.id]).length,
);
const unanswered = computed(() => props.questions.length - answeredCount.value);
const progress = computed(() =>
    Math.round((answeredCount.value / props.questions.length) * 100),
);

const deadlineMs = props.deadline ? new Date(props.deadline).getTime() : null;
const remaining = computed(() =>
    deadlineMs
        ? Math.max(0, Math.floor((deadlineMs - now.value) / 1000))
        : null,
);
const remainingLabel = computed(() => {
    if (remaining.value === null) return null;
    const m = Math.floor(remaining.value / 60);
    const s = remaining.value % 60;
    return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
});

function choose(optionId: number) {
    answers.value = { ...answers.value, [question.value.id]: optionId };
}

function go(index: number) {
    current.value = Math.min(Math.max(index, 0), props.questions.length - 1);
}

function submit() {
    if (submitting.value) return;
    submitting.value = true;
    router.post(
        props.submitUrl,
        { answers: answers.value },
        {
            onSuccess: () => {
                try {
                    localStorage.removeItem(storageKey);
                    localStorage.removeItem(flagKey);
                } catch {
                    // Abaikan.
                }
            },
            onFinish: () => {
                submitting.value = false;
                confirmOpen.value = false;
            },
        },
    );
}

onMounted(() => {
    timer = setInterval(() => {
        now.value = Date.now();
        if (remaining.value === 0) {
            clearInterval(timer);
            submit();
        }
    }, 1000);
});

onBeforeUnmount(() => clearInterval(timer));
</script>

<template>
    <div class="flex flex-1 flex-col gap-5 p-4 md:p-6">
        <div
            class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center"
        >
            <div>
                <h1 class="text-2xl font-bold tracking-tight">{{ title }}</h1>
                <p class="text-muted-foreground text-sm">
                    {{ answeredCount }} dari {{ questions.length }} soal
                    terjawab
                    <template v-if="flaggedCount">
                        · {{ flaggedCount }} ditandai ragu-ragu</template
                    >
                </p>
            </div>
            <div
                v-if="remainingLabel"
                class="inline-flex w-fit items-center gap-2 rounded-xl border bg-white px-4 py-2 text-base font-semibold shadow-sm"
                :class="
                    remaining !== null && remaining < 300
                        ? 'border-destructive text-destructive'
                        : 'border-sky-200 text-slate-700'
                "
            >
                <Clock class="size-5 text-sky-500" /> Sisa Waktu:
                <span class="font-mono tabular-nums">{{ remainingLabel }}</span>
            </div>
        </div>

        <div class="h-3 overflow-hidden rounded-full bg-sky-100">
            <div
                class="h-full rounded-full bg-gradient-to-r from-sky-400 to-blue-600 transition-all"
                :style="{ width: `${progress}%` }"
            ></div>
        </div>

        <div class="grid gap-5 lg:grid-cols-[1fr_20rem]">
            <GlowCard class="gap-5 md:p-8">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="flex flex-wrap items-center gap-2">
                        <span
                            v-if="position.title"
                            class="rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700"
                            >{{ position.title }}</span
                        >
                        <span
                            v-if="flagged[question.id]"
                            class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700"
                            >Ragu-ragu</span
                        >
                    </span>
                    <span
                        v-if="question.topic"
                        class="text-muted-foreground text-xs"
                        >{{ question.topic }}</span
                    >
                </div>

                <div>
                    <p class="text-muted-foreground text-base">
                        {{ isAttitude(question) ? 'Pernyataan' : 'Soal' }}
                        {{ position.number }} dari {{ position.total }}:
                    </p>
                    <p class="mt-1 text-xl leading-snug font-bold md:text-2xl">
                        {{ question.text }}
                    </p>
                </div>

                <p
                    v-if="isAttitude(question)"
                    class="text-muted-foreground -mt-2 text-sm"
                >
                    Pilih tingkat persetujuan Anda terhadap pernyataan di atas.
                    Tidak ada jawaban benar atau salah.
                </p>

                <div
                    v-if="isAttitude(question)"
                    class="grid grid-cols-1 gap-2 sm:grid-cols-5"
                >
                    <button
                        v-for="option in question.options"
                        :key="option.id"
                        type="button"
                        class="flex items-center gap-3 rounded-xl border-2 p-3 text-left transition sm:flex-col sm:gap-2 sm:p-4 sm:text-center"
                        :class="
                            answers[question.id] === option.id
                                ? 'border-sky-500 bg-sky-50 shadow-[0_0_14px_rgba(14,165,233,0.3)]'
                                : 'border-slate-200 hover:border-sky-300 hover:bg-sky-50/50'
                        "
                        @click="choose(option.id)"
                    >
                        <span
                            class="flex size-9 shrink-0 items-center justify-center rounded-full border-2 text-sm font-bold transition"
                            :class="
                                answers[question.id] === option.id
                                    ? 'border-sky-500 bg-sky-500 text-white'
                                    : 'border-slate-300 bg-white'
                            "
                            >{{ option.label }}</span
                        >
                        <span class="text-xs leading-snug font-medium">{{
                            option.text
                        }}</span>
                    </button>
                </div>

                <div v-else class="flex flex-col gap-3">
                    <button
                        v-for="option in question.options"
                        :key="option.id"
                        type="button"
                        class="group flex items-center gap-3 rounded-xl border-2 px-4 py-3.5 text-left transition"
                        :class="
                            answers[question.id] === option.id
                                ? 'border-sky-500 bg-sky-50 shadow-[0_0_14px_rgba(14,165,233,0.3)]'
                                : 'border-slate-200 hover:border-sky-300 hover:bg-sky-50/50'
                        "
                        role="radio"
                        :aria-checked="answers[question.id] === option.id"
                        @click="choose(option.id)"
                    >
                        <span
                            class="flex size-5 shrink-0 items-center justify-center rounded-full border-2 transition"
                            :class="
                                answers[question.id] === option.id
                                    ? 'border-sky-500'
                                    : 'border-slate-300 group-hover:border-sky-300'
                            "
                        >
                            <span
                                v-if="answers[question.id] === option.id"
                                class="size-2.5 rounded-full bg-sky-500"
                            ></span>
                        </span>
                        <span class="text-base leading-relaxed"
                            ><strong>{{ option.label }}.</strong>
                            {{ option.text }}</span
                        >
                    </button>
                </div>

                <div
                    class="flex flex-wrap items-center justify-between gap-3 pt-2"
                >
                    <Button
                        variant="outline"
                        size="lg"
                        class="rounded-xl"
                        :disabled="current === 0"
                        @click="go(current - 1)"
                    >
                        <ChevronLeft /> Kembali
                    </Button>
                    <Button
                        variant="outline"
                        size="lg"
                        class="rounded-xl"
                        :class="
                            flagged[question.id]
                                ? 'border-amber-400 bg-amber-50 text-amber-700 hover:bg-amber-100'
                                : ''
                        "
                        :aria-pressed="!!flagged[question.id]"
                        @click="toggleFlag"
                    >
                        <Flag /> Ragu-ragu
                    </Button>
                    <Button
                        v-if="current < questions.length - 1"
                        size="lg"
                        class="rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white hover:brightness-110"
                        @click="go(current + 1)"
                    >
                        Selanjutnya <ChevronRight />
                    </Button>
                    <Button
                        v-else
                        size="lg"
                        class="rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white shadow-[0_0_18px_var(--color-glow)] hover:brightness-110"
                        @click="confirmOpen = true"
                    >
                        <Send /> Selesai
                    </Button>
                </div>
            </GlowCard>

            <GlowCard
                title="Navigasi Soal"
                subtitle="Biru = dijawab · Kuning = ragu-ragu"
                class="h-fit lg:sticky lg:top-4"
            >
                <div
                    v-for="section in sections"
                    :key="section.key"
                    class="flex flex-col gap-2"
                >
                    <p
                        v-if="sections.length > 1"
                        class="text-muted-foreground text-xs font-semibold"
                    >
                        {{ section.title }}
                    </p>
                    <div class="grid grid-cols-10 gap-1.5 lg:grid-cols-5">
                        <button
                            v-for="({ q, index: i }, n) in section.items"
                            :key="q.id"
                            type="button"
                            class="flex aspect-square items-center justify-center rounded-lg border text-xs font-medium transition"
                            :class="[
                                flagged[q.id]
                                    ? 'border-amber-400 bg-amber-400 text-white'
                                    : answers[q.id]
                                      ? 'bg-primary text-primary-foreground border-primary'
                                      : 'bg-card hover:border-primary/50',
                                i === current
                                    ? 'ring-primary ring-2 ring-offset-2'
                                    : '',
                            ]"
                            :aria-label="`Soal ${i + 1}`"
                            @click="go(i)"
                        >
                            {{ n + 1 }}
                        </button>
                    </div>
                </div>
                <Button
                    class="w-full shadow-[0_0_18px_var(--color-glow)]"
                    @click="confirmOpen = true"
                >
                    <Send /> Kirim Jawaban
                </Button>
            </GlowCard>
        </div>

        <Dialog v-model:open="confirmOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Kirim jawaban {{ label }}?</DialogTitle>
                    <DialogDescription>
                        <template v-if="unanswered > 0">
                            Masih ada
                            <strong class="text-destructive"
                                >{{ unanswered }} soal</strong
                            >
                            yang belum dijawab. Soal pengetahuan yang kosong
                            dihitung salah.
                        </template>
                        <template v-else> Semua soal sudah dijawab. </template>
                        <template v-if="flaggedCount">
                            Ada {{ flaggedCount }} soal yang ditandai ragu-ragu.
                        </template>
                        Jawaban tidak dapat diubah setelah dikirim.
                    </DialogDescription>
                </DialogHeader>
                <DialogFooter class="gap-2">
                    <Button variant="outline" @click="confirmOpen = false"
                        >Periksa lagi</Button
                    >
                    <Button :disabled="submitting" @click="submit">
                        <Send /> Ya, kirim
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </div>
</template>
