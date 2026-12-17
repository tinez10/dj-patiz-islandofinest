<script setup lang="ts">
import { Headphones, Pause, Play } from '@lucide/vue';
import MixCover from '@/components/public/MixCover.vue';
import { useAudioPlayer } from '@/composables/useAudioPlayer';
import { formatCount } from '@/lib/format';
import type { Mix } from '@/types/models';

defineProps<{
    mix: Mix;
}>();

const { playTrack, isPlaying } = useAudioPlayer();
</script>

<template>
    <article
        class="group relative flex flex-col overflow-hidden rounded-sm border border-cream/10 bg-ink-850 p-3 transition-all duration-500 hover:border-flame/40"
    >
        <div class="relative aspect-square overflow-hidden rounded-sm">
            <MixCover
                :genre="mix.genre"
                :image="mix.cover_image"
                class="transition-transform duration-700 group-hover:scale-[1.03]"
            />
            <div
                class="absolute inset-0 bg-gradient-to-t from-ink-950/70 via-transparent to-transparent"
            />

            <button
                type="button"
                class="absolute right-3 bottom-3 flex size-12 items-center justify-center rounded-full bg-cream text-ink-950 shadow-xl transition-all hover:scale-110 hover:bg-flame"
                :aria-label="isPlaying(mix.id) ? 'Pause' : `Play ${mix.title}`"
                @click="playTrack(mix)"
            >
                <Pause v-if="isPlaying(mix.id)" class="size-5" />
                <Play v-else class="ml-0.5 size-5" />
            </button>

            <span
                class="absolute top-3 left-3 flex items-center gap-1.5 rounded-full bg-ink-950/60 px-2.5 py-1 text-[9px] font-semibold tracking-[0.16em] text-cream uppercase backdrop-blur"
            >
                <Headphones class="size-3 text-flame" />
                {{ formatCount(mix.plays_count) }} plays
            </span>
        </div>

        <div class="flex flex-1 flex-col px-2 pt-4 pb-2">
            <div class="flex items-center justify-between gap-2">
                <span
                    class="text-[10px] font-semibold tracking-[0.22em] text-flame uppercase"
                    >{{ mix.genre }}</span
                >
                <span class="text-[10px] text-cream-dim">{{ mix.year }}</span>
            </div>
            <h3
                class="mt-2 font-display text-lg leading-tight tracking-wide text-cream uppercase"
            >
                {{ mix.title }}
            </h3>
            <p
                v-if="mix.description"
                class="mt-2 line-clamp-2 text-xs leading-relaxed text-cream-dim"
            >
                {{ mix.description }}
            </p>
            <div
                class="mt-auto flex items-center justify-between pt-4 text-[10px] tracking-[0.14em] text-cream-dim uppercase"
            >
                <span>{{ mix.duration ?? 'Mix' }}</span>
                <span class="flex items-center gap-1.5">
                    <span
                        class="flex h-2.5 items-end gap-[2px]"
                        aria-hidden="true"
                    >
                        <span
                            v-for="bar in 4"
                            :key="bar"
                            class="w-[2px] origin-bottom bg-flame/70"
                            :class="isPlaying(mix.id) ? 'animate-equalize' : ''"
                            :style="{
                                height: `${4 + bar * 2}px`,
                                animationDelay: `${bar * 0.12}s`,
                            }"
                        />
                    </span>
                    Audio
                </span>
            </div>
        </div>
    </article>
</template>
