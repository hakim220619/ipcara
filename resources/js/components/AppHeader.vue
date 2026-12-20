<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    Bell,
    BookOpenCheck,
    ClipboardCheck,
    ClipboardList,
    LayoutGrid,
    Menu,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import {
    Sheet,
    SheetContent,
    SheetHeader,
    SheetTitle,
    SheetTrigger,
} from '@/components/ui/sheet';
import UserMenuContent from '@/components/UserMenuContent.vue';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { getInitials } from '@/composables/useInitials';
import { dashboard } from '@/routes';
import { index as materiIndex } from '@/routes/materi';
import { index as postTestIndex } from '@/routes/post-test';
import { index as preTestIndex } from '@/routes/pre-test';
import { index as tesIndex } from '@/routes/tes';
import type { NavItem } from '@/types';

/**
 * Header atas untuk mahasiswa (desain "Alur Belajar SERUNI-IPC"): logo, menu belajar, notifikasi, dan avatar.
 */
const page = usePage();
const auth = computed(() => page.props.auth);
const { isCurrentUrl } = useCurrentUrl();

const navItems = computed<NavItem[]>(() =>
    page.props.preTestDone
        ? [
              { title: 'Dashboard', href: dashboard(), icon: LayoutGrid },
              {
                  title: 'Materi Belajar',
                  href: materiIndex(),
                  icon: BookOpenCheck,
              },
              { title: 'Tes & Latihan', href: tesIndex(), icon: ClipboardList },
              {
                  title: 'Post-Test',
                  href: postTestIndex(),
                  icon: ClipboardCheck,
              },
          ]
        : [{ title: 'Pre-Test', href: preTestIndex(), icon: ClipboardCheck }],
);
const homeHref = computed(() =>
    page.props.preTestDone ? dashboard() : preTestIndex(),
);
</script>

<template>
    <header
        class="sticky top-0 z-40 border-b border-sky-100 bg-white/95 shadow-[0_6px_24px_-18px_rgba(15,64,107,0.45)] backdrop-blur"
    >
        <div class="mx-auto flex h-16 items-center gap-3 px-4 md:max-w-7xl">
            <!-- Menu mobile -->
            <div class="lg:hidden">
                <Sheet>
                    <SheetTrigger :as-child="true">
                        <Button variant="ghost" size="icon" class="h-9 w-9">
                            <Menu class="h-5 w-5" />
                        </Button>
                    </SheetTrigger>
                    <SheetContent side="left" class="w-[280px] p-6">
                        <SheetTitle class="sr-only">Menu navigasi</SheetTitle>
                        <SheetHeader class="flex flex-row items-center p-0">
                            <AppLogo :subtitle="false" />
                        </SheetHeader>
                        <nav class="-mx-3 mt-4 flex flex-col gap-1">
                            <Link
                                v-for="item in navItems"
                                :key="item.title"
                                :href="item.href"
                                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-sky-50"
                                :class="
                                    isCurrentUrl(item.href)
                                        ? 'bg-sky-50 text-sky-700'
                                        : ''
                                "
                            >
                                <component :is="item.icon" class="size-5" />
                                {{ item.title }}
                            </Link>
                        </nav>
                    </SheetContent>
                </Sheet>
            </div>

            <Link :href="homeHref" class="flex items-center gap-2">
                <AppLogo :subtitle="false" />
            </Link>

            <nav class="ml-6 hidden h-full items-center gap-1 lg:flex">
                <Link
                    v-for="item in navItems"
                    :key="item.title"
                    :href="item.href"
                    class="relative flex h-full items-center gap-2 px-3 text-sm font-medium text-slate-600 transition hover:text-sky-700"
                    :class="isCurrentUrl(item.href) ? 'text-sky-700' : ''"
                >
                    <component :is="item.icon" class="size-4" />
                    {{ item.title }}
                    <span
                        v-if="isCurrentUrl(item.href)"
                        class="absolute inset-x-2 bottom-0 h-0.5 rounded-full bg-sky-500"
                    ></span>
                </Link>
            </nav>

            <div class="ml-auto flex items-center gap-2">
                <Button
                    variant="ghost"
                    size="icon"
                    class="relative size-10 rounded-full text-slate-500"
                    as-child
                >
                    <Link
                        :href="homeHref"
                        aria-label="Notifikasi"
                        title="Notifikasi"
                    >
                        <Bell class="size-5" />
                    </Link>
                </Button>
                <DropdownMenu>
                    <DropdownMenuTrigger :as-child="true">
                        <Button
                            variant="ghost"
                            size="icon"
                            class="size-10 rounded-full p-1"
                        >
                            <Avatar class="size-8 overflow-hidden rounded-full">
                                <AvatarImage
                                    v-if="auth.user.avatar"
                                    :src="auth.user.avatar"
                                    :alt="auth.user.name"
                                />
                                <AvatarFallback
                                    class="rounded-full bg-slate-200 font-semibold text-slate-600"
                                >
                                    {{ getInitials(auth.user?.name) }}
                                </AvatarFallback>
                            </Avatar>
                        </Button>
                    </DropdownMenuTrigger>
                    <DropdownMenuContent align="end" class="w-56">
                        <UserMenuContent :user="auth.user" />
                    </DropdownMenuContent>
                </DropdownMenu>
            </div>
        </div>
    </header>
</template>
