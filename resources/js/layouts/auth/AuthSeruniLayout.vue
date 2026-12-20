<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { UserPlus, UserRound } from '@lucide/vue';
import { home } from '@/routes';

/**
 * Tampilan masuk & daftar SERUNI-IPC: panel biru berilustrasi perawat di kiri, formulir di kanan.
 */
withDefaults(
    defineProps<{
        title: string;
        description?: string;
        /** Ikon di atas formulir: masuk (pengguna) atau daftar (tambah pengguna). */
        icon?: 'login' | 'register';
    }>(),
    { icon: 'login' },
);
</script>

<template>
    <div
        class="bg-seruni flex min-h-svh items-center justify-center p-4 md:p-8"
    >
        <div
            class="seruni-frame grid w-full max-w-5xl overflow-hidden rounded-[2rem] bg-white md:grid-cols-[1.05fr_1fr]"
        >
            <!-- Panel ilustrasi -->
            <div
                class="relative hidden flex-col justify-between overflow-hidden bg-gradient-to-br from-[#1e88e5] via-[#1565c0] to-[#0b2a5b] p-8 text-white md:flex"
            >
                <div
                    class="absolute -top-24 -left-24 size-72 rounded-full bg-white/15 blur-2xl"
                    aria-hidden="true"
                ></div>
                <div
                    class="absolute -right-20 -bottom-24 size-80 rounded-full bg-cyan-300/30 blur-3xl"
                    aria-hidden="true"
                ></div>
                <Link :href="home()" class="relative flex items-center gap-2">
                    <img
                        src="/images/logo-seruni.png"
                        alt="Logo SERUNI-IPC"
                        class="size-12 shrink-0 object-contain drop-shadow-[0_2px_6px_rgba(30,136,229,0.45)]"
                    />
                    <span class="text-lg font-extrabold tracking-wide"
                        >SERUNI-IPC</span
                    >
                </Link>
                <div
                    class="relative flex flex-1 items-center justify-center py-6"
                >
                    <div
                        class="relative flex aspect-square w-full max-w-sm items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-white to-sky-100 shadow-[0_0_0_10px_rgba(255,255,255,0.18),0_30px_60px_-20px_rgba(8,47,73,0.6)]"
                    >
                        <img
                            src="/images/hero-perawat.webp"
                            alt="Ilustrasi perawat SERUNI-IPC"
                            class="w-[118%] max-w-none translate-x-[8%] mix-blend-multiply"
                        />
                    </div>
                </div>
                <div class="relative">
                    <p class="text-xl font-bold">System Education by Runi</p>
                    <p class="text-sm text-white/85">
                        for Infection Prevention and Control — Belajar
                        Pencegahan &amp; Pengendalian Infeksi dengan mudah dan
                        menyenangkan
                    </p>
                </div>
            </div>

            <!-- Formulir -->
            <div class="flex flex-col justify-center gap-6 p-6 sm:p-10">
                <div class="flex flex-col items-center gap-3 text-center">
                    <div
                        class="flex size-24 items-center justify-center rounded-full bg-gradient-to-br from-[#42a5f5] to-[#1565c0] text-white shadow-[0_0_0_6px_hsl(205_85%_92%),0_12px_24px_-10px_rgba(21,101,192,0.7)]"
                    >
                        <UserPlus v-if="icon === 'register'" class="size-12" />
                        <UserRound v-else class="size-12" />
                    </div>
                    <p class="text-3xl font-extrabold tracking-wide">
                        <span class="text-[hsl(215_60%_22%)]">SERUNI-</span
                        ><span class="text-[hsl(205_85%_50%)]">IPC</span>
                    </p>
                    <div>
                        <h1 class="text-lg font-semibold">{{ title }}</h1>
                        <p
                            v-if="description"
                            class="text-muted-foreground text-sm"
                        >
                            {{ description }}
                        </p>
                    </div>
                </div>
                <slot />
            </div>
        </div>
    </div>
</template>
