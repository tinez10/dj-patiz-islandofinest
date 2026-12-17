<script setup lang="ts">
import { computed } from 'vue';

const props = withDefaults(
    defineProps<{
        genre: string;
        compact?: boolean;
        image?: string | null;
    }>(),
    {
        compact: false,
        image: null,
    },
);

const palettes: Record<string, string> = {
    'Roots Reggae': 'from-emerald-600 via-green-800 to-zinc-950',
    Dancehall: 'from-yellow-400 via-lime-600 to-green-950',
    Dub: 'from-teal-500 via-emerald-800 to-slate-950',
    'Lovers Rock': 'from-rose-500 via-red-800 to-zinc-950',
    Ska: 'from-amber-300 via-orange-600 to-neutral-950',
    'Reggae Soul': 'from-lime-400 via-emerald-700 to-teal-950',
    'Old School': 'from-yellow-500 via-red-700 to-green-950',
    Riddims: 'from-green-500 via-yellow-600 to-red-900',
    Throwback: 'from-fuchsia-500 via-purple-800 to-slate-950',
};

const palette = computed(
    () => palettes[props.genre] ?? 'from-flame via-gold to-ink-950',
);
</script>

<template>
    <div
        class="relative isolate flex h-full w-full items-center justify-center overflow-hidden bg-gradient-to-br"
        :class="palette"
    >
        <img
            v-if="image"
            :src="image"
            alt=""
            class="absolute inset-0 h-full w-full object-cover"
        />
        <template v-else>
            <div class="absolute inset-0 bg-noise opacity-40 mix-blend-overlay" />
            <div
                class="absolute -top-1/4 -right-1/4 size-[85%] rounded-full border border-white/20"
            />
            <div
                class="absolute -top-1/4 -right-1/4 size-[62%] rounded-full border border-white/15"
            />
            <div
                class="absolute -top-1/4 -right-1/4 size-[40%] rounded-full border border-white/10"
            />
            <div
                class="absolute -bottom-1/3 -left-1/4 size-[70%] rounded-full bg-black/30 blur-2xl"
            />
            <div v-if="!compact" class="relative z-10 px-4 text-center">
                <p
                    class="font-display text-[clamp(0.95rem,2vw,1.6rem)] leading-none tracking-wide text-white uppercase"
                >
                    {{ genre }}
                </p>
                <p
                    class="mt-2 text-[8px] tracking-[0.3em] text-white/60 uppercase"
                >
                    DJ Patiz · Islandoz Finest
                </p>
            </div>
            <span
                class="absolute right-2 bottom-2 font-display text-[9px] tracking-[0.25em] text-white/40"
                >IF</span
            >
            <span
                class="absolute top-2 left-2 font-display text-[9px] tracking-[0.25em] text-white/40"
                >{{ genre.slice(0, 3).toUpperCase() }}</span
            >
        </template>
    </div>
</template>
