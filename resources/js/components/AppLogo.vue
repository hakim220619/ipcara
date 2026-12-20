<script setup lang="ts">
// inverse: teks terang untuk latar gelap (sidebar admin berwarna navy).
withDefaults(defineProps<{ subtitle?: boolean; inverse?: boolean }>(), {
    subtitle: true,
    inverse: false,
});
</script>

<template>
    <img
        src="/images/logo-seruni.png"
        alt="Logo SERUNI-IPC"
        class="size-11 shrink-0 object-contain drop-shadow-[0_2px_6px_rgba(30,136,229,0.45)]"
    />
    <div class="ml-1 grid flex-1 text-left text-sm">
        <span
            class="mb-0.5 truncate text-base leading-tight font-extrabold tracking-wide"
            ><span :class="inverse ? 'text-white' : 'text-[hsl(215_60%_22%)]'"
                >SERUNI-</span
            ><span :class="inverse ? 'text-sky-300' : 'text-[hsl(205_85%_50%)]'"
                >IPC</span
            ></span
        >
        <span
            v-if="subtitle"
            :class="inverse ? 'text-sky-100/70' : 'text-muted-foreground'"
            class="truncate text-[10px] leading-tight"
            >Adaptive IPC Learning</span
        >
    </div>
</template>
