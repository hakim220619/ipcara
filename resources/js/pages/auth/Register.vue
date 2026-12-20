<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import AuthSeruniLayout from '@/layouts/auth/AuthSeruniLayout.vue';
import { login } from '@/routes';
import { store } from '@/routes/register';

defineProps<{
    passwordRules: string;
}>();

const selectClass =
    'border-input focus-visible:border-ring focus-visible:ring-ring/50 h-11 w-full rounded-md border bg-transparent px-3 text-sm shadow-xs outline-none focus-visible:ring-[3px]';
</script>

<template>
    <Head title="Daftar" />

    <AuthSeruniLayout
        title="Daftar Akun Mahasiswa"
        icon="register"
        description="Lengkapi data diri Anda untuk mulai belajar"
    >
        <Form
            v-bind="store.form()"
            :reset-on-success="['password']"
            v-slot="{ errors, processing }"
            class="flex flex-col gap-4"
        >
            <div class="grid gap-2">
                <Label for="name">Nama</Label>
                <Input
                    id="name"
                    type="text"
                    required
                    autofocus
                    :tabindex="1"
                    autocomplete="name"
                    name="name"
                    placeholder="Nama lengkap sesuai data kampus"
                    class="h-11"
                />
                <InputError :message="errors.name" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="grid gap-2">
                    <Label for="usia">Usia</Label>
                    <Input
                        id="usia"
                        type="number"
                        name="usia"
                        required
                        min="15"
                        max="80"
                        :tabindex="2"
                        placeholder="Tahun"
                        class="h-11"
                    />
                    <InputError :message="errors.usia" />
                </div>
                <div class="grid gap-2">
                    <Label for="jenis_kelamin">Jenis kelamin</Label>
                    <select
                        id="jenis_kelamin"
                        name="jenis_kelamin"
                        required
                        :tabindex="3"
                        :class="selectClass"
                    >
                        <option value="" disabled selected>Pilih</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                    <InputError :message="errors.jenis_kelamin" />
                </div>
            </div>

            <div class="grid grid-cols-[1fr_8rem] gap-4">
                <div class="grid gap-2">
                    <Label for="nim">NIM</Label>
                    <Input
                        id="nim"
                        type="text"
                        required
                        :tabindex="4"
                        name="nim"
                        inputmode="numeric"
                        placeholder="Nomor Induk Mahasiswa"
                        class="h-11"
                    />
                    <InputError :message="errors.nim" />
                </div>
                <div class="grid gap-2">
                    <Label for="semester">Semester</Label>
                    <select
                        id="semester"
                        name="semester"
                        required
                        :tabindex="5"
                        :class="selectClass"
                    >
                        <option value="" disabled selected>Pilih</option>
                        <option v-for="n in 8" :key="n" :value="n">
                            {{ n }}
                        </option>
                    </select>
                    <InputError :message="errors.semester" />
                </div>
            </div>

            <div class="grid gap-2">
                <Label for="email">Email Gmail</Label>
                <Input
                    id="email"
                    type="email"
                    required
                    :tabindex="6"
                    autocomplete="email"
                    name="email"
                    placeholder="nama@gmail.com"
                    class="h-11"
                />
                <p class="text-muted-foreground text-xs">
                    Gunakan Gmail aktif. Tautan verifikasi dan pengingat belajar
                    harian dikirim ke email ini.
                </p>
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2">
                <Label for="password">Password</Label>
                <PasswordInput
                    id="password"
                    required
                    :tabindex="7"
                    autocomplete="new-password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    :passwordrules="passwordRules"
                    class="h-11"
                />
                <InputError :message="errors.password" />
            </div>

            <Button
                type="submit"
                class="mt-1 h-12 w-full rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-base font-bold tracking-wider text-white shadow-[0_12px_24px_-12px_rgba(14,116,203,0.8)] hover:brightness-110"
                :tabindex="8"
                :disabled="processing"
                data-test="register-user-button"
            >
                <Spinner v-if="processing" />
                DAFTAR
            </Button>

            <div class="text-muted-foreground text-center text-sm">
                Sudah punya akun?
                <TextLink
                    :href="login()"
                    class="font-semibold text-sky-600"
                    :tabindex="9"
                    >Masuk</TextLink
                >
            </div>
        </Form>
    </AuthSeruniLayout>
</template>
