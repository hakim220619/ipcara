<script setup lang="ts">
import { Form, Head, usePage } from '@inertiajs/vue3';
import { MailCheck } from '@lucide/vue';
import { computed } from 'vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import AuthSeruniLayout from '@/layouts/auth/AuthSeruniLayout.vue';
import { logout } from '@/routes';
import { send } from '@/routes/verification';

defineProps<{
    status?: string;
}>();

const email = computed(() => usePage().props.auth?.user?.email ?? '');
</script>

<template>
    <Head title="Verifikasi Email" />

    <AuthSeruniLayout
        title="Verifikasi Email Gmail Anda"
        description="Satu langkah lagi sebelum mulai belajar"
        icon="register"
    >
        <div
            class="flex flex-col items-center gap-3 rounded-2xl border-2 border-sky-200 bg-sky-50 p-5 text-center"
        >
            <MailCheck class="size-10 text-sky-600" />
            <p class="text-base leading-relaxed text-slate-700">
                Kami telah mengirim tautan verifikasi ke
                <strong class="text-slate-900">{{ email }}</strong
                >. Buka Gmail Anda, lalu klik tombol
                <strong>Verifikasi Email</strong> pada pesan dari SERUNI-IPC.
            </p>
            <p class="text-muted-foreground text-sm">
                Email ini juga dipakai untuk pengingat belajar harian setelah
                pre-test. Tidak menemukan pesannya? Periksa folder Spam atau
                Promosi.
            </p>
        </div>

        <div
            v-if="status === 'verification-link-sent'"
            class="rounded-xl bg-emerald-50 p-3 text-center text-sm font-medium text-emerald-700"
        >
            Tautan verifikasi baru sudah dikirim ke email Anda.
        </div>

        <Form
            v-bind="send.form()"
            class="flex flex-col gap-4 text-center"
            v-slot="{ processing }"
        >
            <Button
                :disabled="processing"
                class="h-12 w-full rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-base font-bold text-white hover:brightness-110"
            >
                <Spinner v-if="processing" />
                KIRIM ULANG EMAIL VERIFIKASI
            </Button>

            <TextLink
                :href="logout()"
                as="button"
                class="mx-auto block text-sm"
            >
                Keluar
            </TextLink>
        </Form>
    </AuthSeruniLayout>
</template>
