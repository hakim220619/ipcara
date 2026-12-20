<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { ArrowRight, CheckCircle2, CircleHelp, XCircle } from '@lucide/vue';
import { computed } from 'vue';
import GlowCard from '@/components/seruni-ipc/GlowCard.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { store } from '@/routes/pertanyaan-awal';

/**
 * Pertanyaan awal sebelum pre-test (dijawab sekali saat login pertama).
 */
const form = useForm({
    pernah_pembelajaran_ppi: null as boolean | null,
    pernah_praktik_rs: null as boolean | null,
});

const questions = [
    {
        key: 'pernah_pembelajaran_ppi',
        text: 'Apakah pernah mendapatkan pembelajaran PPI sebelumnya?',
    },
    {
        key: 'pernah_praktik_rs',
        text: 'Apakah sudah pernah praktik di RS?',
    },
] as const;

const choices = [
    { value: true, label: 'PERNAH', icon: CheckCircle2 },
    { value: false, label: 'TIDAK PERNAH', icon: XCircle },
];

const complete = computed(
    () =>
        form.pernah_pembelajaran_ppi !== null &&
        form.pernah_praktik_rs !== null,
);

function submit() {
    form.post(store.url());
}
</script>

<template>
    <Head title="Pertanyaan Awal" />

    <div class="flex flex-1 flex-col items-center p-4 md:p-8">
        <div class="flex w-full max-w-3xl flex-col gap-5">
            <div class="text-center">
                <span
                    class="inline-flex items-center gap-1.5 rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700"
                >
                    <CircleHelp class="size-3.5" /> Sebelum Pre-Test
                </span>
                <h1
                    class="mt-3 text-3xl font-extrabold tracking-tight md:text-4xl"
                >
                    Pertanyaan Awal
                </h1>
                <p class="text-muted-foreground mt-1 text-base">
                    Jawab dua pertanyaan singkat berikut, lalu lanjut ke
                    pre-test.
                </p>
            </div>

            <form class="flex flex-col gap-5" @submit.prevent="submit">
                <GlowCard
                    v-for="(question, i) in questions"
                    :key="question.key"
                    class="gap-4 md:p-7"
                >
                    <p class="flex items-start gap-3 text-lg font-semibold">
                        <span
                            class="flex size-8 shrink-0 items-center justify-center rounded-full bg-sky-500 text-base font-bold text-white"
                            >{{ i + 1 }}</span
                        >
                        {{ question.text }}
                    </p>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <button
                            v-for="choice in choices"
                            :key="choice.label"
                            type="button"
                            class="flex items-center justify-center gap-2 rounded-xl border-2 px-4 py-4 text-base font-bold tracking-wide transition"
                            :class="
                                form[question.key] === choice.value
                                    ? 'border-[#0d47a1] bg-[#0d47a1] text-white shadow-[0_0_18px_rgba(13,71,161,0.55)]'
                                    : 'border-slate-200 text-slate-600 hover:border-sky-300 hover:bg-sky-50/50'
                            "
                            :aria-pressed="form[question.key] === choice.value"
                            @click="form[question.key] = choice.value"
                        >
                            <component :is="choice.icon" class="size-5" />
                            {{ choice.label }}
                        </button>
                    </div>
                    <InputError :message="form.errors[question.key]" />
                </GlowCard>

                <Button
                    type="submit"
                    size="lg"
                    class="h-14 w-full rounded-2xl bg-gradient-to-r from-sky-500 to-blue-600 text-lg font-bold text-white shadow-lg hover:brightness-110 sm:mx-auto sm:w-auto sm:px-12"
                    :disabled="!complete || form.processing"
                >
                    Lanjut ke Pre-Test <ArrowRight class="size-5" />
                </Button>
            </form>
        </div>
    </div>
</template>
