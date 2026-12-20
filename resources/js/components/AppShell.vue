<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { SidebarProvider } from '@/components/ui/sidebar';
import type { AppVariant } from '@/types';

type Props = {
    variant?: AppVariant;
};

withDefaults(defineProps<Props>(), {
    variant: 'sidebar',
});

const isOpen = usePage().props.sidebarOpen;
</script>

<template>
    <div
        v-if="variant === 'header'"
        class="bg-seruni flex min-h-screen w-full flex-col p-2 sm:p-4 md:p-6"
    >
        <div
            class="seruni-frame mx-auto flex w-full max-w-7xl flex-1 flex-col overflow-clip rounded-2xl bg-[linear-gradient(180deg,#eef6fd,#f8fbff)] md:rounded-3xl"
        >
            <slot />
        </div>
    </div>
    <SidebarProvider v-else :default-open="isOpen">
        <slot />
    </SidebarProvider>
</template>
