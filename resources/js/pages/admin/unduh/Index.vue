<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Download, FileSpreadsheet, Sigma } from '@lucide/vue';
import GlowCard from '@/components/seruni-ipc/GlowCard.vue';
import { Button } from '@/components/ui/button';
import {
    complete as exportComplete,
    index as exportIndex,
    spss as exportSpss,
} from '@/routes/admin/export';

defineProps<{
    students: number;
    completed: { pre: number; post: number };
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Unduh Data', href: exportIndex() }],
    },
});

const completeSheets = [
    'Responden — identitas, usia, jenis kelamin, semester, riwayat PPI & praktik RS',
    'Ringkasan Nilai — skor pre-test & post-test, status KKM, skor sikap, selisih',
    'Nilai per Modul — nilai M1–M13 pre-test dan post-test',
    'Sikap ASPS per Dimensi — skor 5 dimensi dan total',
    'Jawaban Pengetahuan & Jawaban Sikap ASPS — jawaban tiap soal/butir',
    'Progres Materi & Latihan Materi — status belajar, mastery, skor latihan',
];

const spssPoints = [
    'Satu baris per mahasiswa, baris pertama berisi nama variabel (PRE_P01, POST_ASPS, …)',
    'Isi berupa angka berkode (contoh JK: 1 = Laki-laki, 2 = Perempuan); sel kosong = data hilang',
    'Butir soal (benar = 1, salah = 0), butir ASPS 1–5, skor dimensi, total, nilai per modul',
    'Sheet Codebook berisi label variabel dan kode nilainya, sheet Petunjuk berisi cara impor',
];
</script>

<template>
    <Head title="Unduh Data" />

    <div class="bg-grid-glow flex flex-1 flex-col gap-5 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Unduh Data</h1>
            <p class="text-muted-foreground text-sm">
                {{ students }} mahasiswa · {{ completed.pre }} sudah pre-test ·
                {{ completed.post }} sudah post-test
            </p>
        </div>

        <div class="grid gap-5 lg:grid-cols-2">
            <GlowCard
                title="Excel Lengkap"
                subtitle="Seluruh data dalam beberapa sheet, mudah dibaca dan dicetak"
            >
                <div class="flex flex-1 flex-col gap-4">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex size-12 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700"
                        >
                            <FileSpreadsheet class="size-6" />
                        </div>
                        <p class="text-sm font-semibold">
                            SERUNI-IPC_Data_Lengkap.xlsx
                        </p>
                    </div>
                    <ul
                        class="text-muted-foreground flex flex-col gap-1.5 text-sm"
                    >
                        <li
                            v-for="item in completeSheets"
                            :key="item"
                            class="flex gap-2"
                        >
                            <span class="text-primary font-bold">•</span>
                            {{ item }}
                        </li>
                    </ul>
                    <Button as-child size="lg" class="mt-auto w-full">
                        <a :href="exportComplete.url()" download>
                            <Download /> Unduh Excel Lengkap
                        </a>
                    </Button>
                </div>
            </GlowCard>

            <GlowCard
                title="Excel untuk SPSS"
                subtitle="Siap diimpor ke SPSS: File → Import Data → Excel"
            >
                <div class="flex flex-1 flex-col gap-4">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex size-12 items-center justify-center rounded-xl bg-violet-100 text-violet-700"
                        >
                            <Sigma class="size-6" />
                        </div>
                        <p class="text-sm font-semibold">
                            SERUNI-IPC_Data_SPSS.xlsx
                        </p>
                    </div>
                    <ul
                        class="text-muted-foreground flex flex-col gap-1.5 text-sm"
                    >
                        <li
                            v-for="item in spssPoints"
                            :key="item"
                            class="flex gap-2"
                        >
                            <span class="text-primary font-bold">•</span>
                            {{ item }}
                        </li>
                    </ul>
                    <Button
                        as-child
                        size="lg"
                        class="mt-auto w-full bg-violet-600 hover:bg-violet-700"
                    >
                        <a :href="exportSpss.url()" download>
                            <Download /> Unduh Excel SPSS
                        </a>
                    </Button>
                </div>
            </GlowCard>
        </div>
    </div>
</template>
