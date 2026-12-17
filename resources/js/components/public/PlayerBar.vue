<script setup lang="ts">
import { Pause, Play, X } from '@lucide/vue';
import { computed } from 'vue';
import MixCover from '@/components/public/MixCover.vue';
import { useAudioPlayer } from '@/composables/useAudioPlayer';

const { state, toggle, seek, close } = useAudioPlayer();

const displayDuration = computed(() => {
    const seconds = Math.floor(state.duration || 0);
    const minutes = Math.floor(seconds / 60);
    const rest = seconds % 60;

    return `${minutes}:${rest.toString().padStart(2, '0')}`;
});

const displayProgress = computed(() => {
    const seconds = Math.floor(state.progress || 0);
    const minutes = Math.floor(seconds / 60);
    const rest = seconds % 60;

    return `${minutes}:${rest.toString().padStart(2, '0')}`;
});

const percent = computed(() =>
    state.duration > 0 ? (state.progress / state.duration) * 100 : 0,
);

function onSeek(event: Event): void {
    seek(Number((event.target as HTMLInputElement).value));
}
</script>

<template>
    <Transition
        enter-active-class="transition duration-300 ease-out"
        enter-from-class="translate-y-full opacity-0"
        enter-to-class="translate-y-0 opacity-100"
        leave-active-class="transition duration-200 ease-in"
        leave-from-class="translate-y-0 opacity-100"
        leave-to-class="translate-y-full opacity-0"
    >
        <div
            v-if="state.track"
            class="fixed inset-x-0 bottom-0 z-40 border-t border-cream/15 bg-ink-900/95 backdrop-blur-xl"
        >
            <div
                class="absolute inset-x-0 top-0 h-px bg-cream/10"
                aria-hidden="true"
            >
                <div
                    class="h-full bg-flame transition-[width] duration-200"
                    :style="{ width: `${percent}%` }"
                />
            </div>
            <div
                class="mx-auto flex max-w-7xl items-center gap-3 px-4 py-3 sm:gap-5 sm:px-8"
            >
                <div class="size-12 shrink-0 overflow-hidden rounded-sm sm:size-14">
                    <MixCover
                        :genre="state.track.genre"
                        :image="state.track.cover_image"
                        compact
                    />
                </div>

                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-3">
                        <p
                            class="truncate text-sm font-semibold text-cream sm:text-base"
                        >
                            {{ state.track.title }}
                        </p>
                        <span
                            class="hidden shrink-0 rounded-full border border-cream/15 px-2 py-0.5 text-[9px] tracking-[0.2em] text-cream-dim uppercase sm:inline"
                            >{{ state.track.genre }}</span
                        >
                    </div>
                    <div class="mt-2 flex items-center gap-3">
                        <span
                            class="hidden text-[10px] tabular-nums text-cream-dim sm:inline"
                            >{{ displayProgress }}</span
                        >
                        <input
                            type="range"
                            min="0"
                            :max="state.duration || 0"
                            step="0.1"
                            :value="state.progress"
                            aria-label="Seek"
                            class="h-1 w-full cursor-pointer appearance-none rounded-full bg-cream/15 accent-flame"
                            @input="onSeek"
                        />
                        <span
                            class="hidden text-[10px] tabular-nums text-cream-dim sm:inline"
                            >{{ displayDuration }}</span
                        >
                    </div>
                </div>

                <button
                    type="button"
                    class="flex size-11 shrink-0 items-center justify-center rounded-full bg-flame text-ink-950 transition-colors hover:bg-cream sm:size-12"
                    :aria-label="state.playing ? 'Pause' : 'Play'"
                    @click="toggle"
                >
                    <Pause v-if="state.playing" class="size-5" />
                    <Play v-else class="ml-0.5 size-5" />
                </button>

                <button
                    type="button"
                    class="flex size-9 shrink-0 items-center justify-center rounded-full text-cream-dim transition-colors hover:bg-cream/10 hover:text-cream"
                    aria-label="Close player"
                    @click="close"
                >
                    <X class="size-4" />
                </button>
            </div>
        </div>
    </Transition>
</template>
