<script setup lang="ts">
import { Form, Head, usePage } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import DeleteUser from '@/components/DeleteUser.vue';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { edit } from '@/routes/profile';
import { send } from '@/routes/verification';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Profile settings',
                href: edit(),
            },
        ],
    },
});

const page = usePage();
const user = computed(() => page.props.auth.user);
const isMahasiswa = computed(() => user.value.role === 'mahasiswa');
</script>

<template>
    <Head title="Profile settings" />

    <h1 class="sr-only">Profile settings</h1>

    <div class="flex flex-col space-y-6">
        <Heading
            variant="small"
            title="Profile"
            description="Update your name and email address"
        />

        <Form
            v-bind="ProfileController.update.form()"
            class="space-y-6"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-2">
                <Label for="name">Name</Label>
                <Input
                    id="name"
                    class="mt-1 block w-full"
                    name="name"
                    :default-value="user.name"
                    required
                    autocomplete="name"
                    placeholder="Full name"
                />
                <InputError class="mt-2" :message="errors.name" />
            </div>

            <div v-if="isMahasiswa" class="grid gap-4 sm:grid-cols-[1fr_8rem]">
                <div class="grid gap-2">
                    <Label for="nim">NIM</Label>
                    <Input
                        id="nim"
                        class="mt-1 block w-full"
                        :default-value="user.nim ?? '-'"
                        disabled
                    />
                    <p class="text-muted-foreground text-xs">
                        NIM hanya dapat diubah oleh admin.
                    </p>
                </div>
                <div class="grid gap-2">
                    <Label for="semester">Semester</Label>
                    <select
                        id="semester"
                        name="semester"
                        required
                        class="border-input focus-visible:border-ring focus-visible:ring-ring/50 mt-1 h-9 w-full rounded-md border bg-transparent px-3 text-sm shadow-xs outline-none focus-visible:ring-[3px]"
                    >
                        <option
                            v-for="n in 14"
                            :key="n"
                            :value="n"
                            :selected="user.semester === n"
                        >
                            {{ n }}
                        </option>
                    </select>
                    <InputError class="mt-2" :message="errors.semester" />
                </div>
            </div>

            <div v-if="isMahasiswa" class="grid gap-4 sm:grid-cols-3">
                <div class="grid gap-2">
                    <Label for="jenis_kelamin">Jenis kelamin</Label>
                    <select
                        id="jenis_kelamin"
                        name="jenis_kelamin"
                        class="border-input focus-visible:border-ring focus-visible:ring-ring/50 h-9 w-full rounded-md border bg-transparent px-3 text-sm shadow-xs outline-none focus-visible:ring-[3px]"
                    >
                        <option
                            value="L"
                            :selected="user.jenis_kelamin === 'L'"
                        >
                            Laki-laki
                        </option>
                        <option
                            value="P"
                            :selected="user.jenis_kelamin === 'P'"
                        >
                            Perempuan
                        </option>
                    </select>
                    <InputError :message="errors.jenis_kelamin" />
                </div>
                <div class="grid gap-2">
                    <Label for="usia">Usia (tahun)</Label>
                    <Input
                        id="usia"
                        name="usia"
                        type="number"
                        min="15"
                        max="80"
                        :default-value="user.usia ?? undefined"
                        placeholder="mis. 20"
                    />
                    <InputError :message="errors.usia" />
                </div>
                <div class="grid gap-2">
                    <Label for="no_hp">No. HP / WhatsApp</Label>
                    <Input
                        id="no_hp"
                        name="no_hp"
                        type="tel"
                        inputmode="tel"
                        :default-value="user.no_hp ?? undefined"
                        placeholder="08xxxxxxxxxx"
                    />
                    <InputError :message="errors.no_hp" />
                </div>
            </div>

            <div class="grid gap-2">
                <Label for="username">Username</Label>
                <Input
                    id="username"
                    class="mt-1 block w-full"
                    name="username"
                    :default-value="user.username ?? ''"
                    :required="isMahasiswa"
                    autocomplete="username"
                    placeholder="Username untuk masuk"
                />
                <InputError class="mt-2" :message="errors.username" />
            </div>

            <div class="grid gap-2">
                <Label for="email">Email address</Label>
                <Input
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    name="email"
                    :default-value="user.email"
                    required
                    autocomplete="email"
                    placeholder="Email address"
                />
                <InputError class="mt-2" :message="errors.email" />
            </div>

            <div v-if="page.props.mustVerifyEmail && !user.email_verified_at">
                <p class="text-muted-foreground -mt-4 text-sm">
                    Your email address is unverified.
                    <Link
                        :href="send()"
                        as="button"
                        class="text-foreground underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current! dark:decoration-neutral-500"
                    >
                        Click here to re-send the verification email.
                    </Link>
                </p>

                <div
                    v-if="page.props.status === 'verification-link-sent'"
                    class="mt-2 text-sm font-medium text-green-600"
                >
                    A new verification link has been sent to your email address.
                </div>
            </div>

            <div class="flex items-center gap-4">
                <Button :disabled="processing" data-test="update-profile-button"
                    >Save</Button
                >
            </div>
        </Form>
    </div>

    <DeleteUser />
</template>
