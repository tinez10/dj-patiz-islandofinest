<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowRight,
    Camera,
    ChevronLeft,
    ChevronRight,
    X,
} from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import PageHero from '@/components/public/PageHero.vue';
import type { GalleryImage } from '@/types/models';

const props = defineProps<{
    images: GalleryImage[];
    categories: string[];
}>();

const category = ref<string>('all');
const activeIndex = ref<number | null>(null);

const filtered = computed(() =>
    category.value === 'all'
        ? props.images
        : props.images.filter((image) => image.category === category.value),
);

const active = computed(() =>
    activeIndex.value === null ? null : (filtered.value[activeIndex.value] ?? null),
);

function open(index: number): void {
    activeIndex.value = index;
}

function close(): void {
    activeIndex.value = null;
}

function step(direction: 1 | -1): void {
    if (activeIndex.value === null || !filtered.value.length) {
        return;
    }

    activeIndex.value =
        (activeIndex.value + direction + filtered.value.length) %
        filtered.value.length;
}

function onKeydown(event: KeyboardEvent): void {
    if (activeIndex.value === null) {
        return;
    }

    if (event.key === 'Escape') {
        close();
    } else if (event.key === 'ArrowRight') {
        step(1);
    } else if (event.key === 'ArrowLeft') {
        step(-1);
    }
}

watch(activeIndex, (value) => {
    document.body.style.overflow = value === null ? '' : 'hidden';
});

watch(category, close);

onMounted(() => window.addEventListener('keydown', onKeydown));

onBeforeUnmount(() => {
    window.removeEventListener('keydown', onKeydown);
    document.body.style.overflow = '';
});
</script>

<template>
    <Head title="Gallery">
        <meta
            name="description"
            content="Photos from DJ Patiz live sets, rooftop sessions, festivals and afterparties across Nairobi and beyond."
        />
    </Head>

    <PageHero
        eyebrow="The gallery"
        title="Caught in the moment"
        description="Sweat, lights, hands in the air. A look inside the rooms where the Islandoz Finest sound does its work."
    >
        <template #actions>
            <div
                class="flex flex-wrap items-center gap-5 text-[10px] tracking-[0.18em] text-cream-dim uppercase"
            >
                <span class="flex items-center gap-2">
                    <Camera class="size-4 text-flame" />
                    {{ images.length }} frames
                </span>
                <span>Updated after every run</span>
            </div>
        </template>
    </PageHero>

    <section class="py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div
                class="flex flex-wrap items-center gap-2 border-b border-cream/10 pb-8"
            >
                <button
                    type="button"
                    class="rounded-full px-4 py-2 text-[10px] font-bold tracking-[0.16em] uppercase transition-colors"
                    :class="
                        category === 'all'
                            ? 'bg-flame text-ink-950'
                            : 'border border-cream/15 text-cream-dim hover:border-flame/50 hover:text-cream'
                    "
                    @click="category = 'all'"
                >
                    All frames
                </button>
                <button
                    v-for="item in categories"
                    :key="item"
                    type="button"
                    class="rounded-full px-4 py-2 text-[10px] font-bold tracking-[0.16em] uppercase transition-colors"
                    :class="
                        category === item
                            ? 'bg-flame text-ink-950'
                            : 'border border-cream/15 text-cream-dim hover:border-flame/50 hover:text-cream'
                    "
                    @click="category = item"
                >
                    {{ item }}
                </button>
            </div>

            <p
                class="mt-6 text-[10px] tracking-[0.2em] text-cream-dim uppercase"
            >
                {{ filtered.length }}
                {{ filtered.length === 1 ? 'photo' : 'photos' }}
                <template v-if="category !== 'all'"> · {{ category }}</template>
            </p>

            <div
                v-if="filtered.length"
                class="mt-6 grid auto-rows-[14rem] grid-cols-2 gap-3 sm:auto-rows-[16rem] lg:grid-cols-4"
            >
                <button
                    v-for="(image, index) in filtered"
                    :key="image.id"
                    type="button"
                    class="group relative overflow-hidden rounded-sm border border-cream/10 bg-ink-850 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-flame"
                    :class="[
                        index % 7 === 0 ? 'sm:col-span-2 sm:row-span-2' : '',
                        index % 5 === 3 ? 'lg:row-span-2' : '',
                    ]"
                    @click="open(index)"
                >
                    <img
                        :src="image.image_path"
                        :alt="image.title"
                        loading="lazy"
                        class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
                    />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-ink-950/90 via-ink-950/10 to-transparent opacity-80 transition-opacity group-hover:opacity-100"
                    />
                    <div class="absolute inset-x-0 bottom-0 p-4">
                        <span
                            class="text-[9px] font-bold tracking-[0.2em] text-flame uppercase"
                            >{{ image.category }}</span
                        >
                        <p
                            class="mt-1 font-display text-base leading-tight tracking-wide text-cream uppercase sm:text-lg"
                        >
                            {{ image.title }}
                        </p>
                    </div>
                    <span
                        class="absolute top-3 right-3 flex size-8 translate-y-1 items-center justify-center rounded-full bg-flame text-ink-950 opacity-0 transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100"
                    >
                        <ArrowRight class="size-4" />
                    </span>
                </button>
            </div>

            <div
                v-else
                class="mt-6 flex flex-col items-center rounded-sm border border-dashed border-cream/15 bg-ink-850 px-6 py-20 text-center"
            >
                <Camera class="size-9 text-flame" />
                <p class="mt-4 font-display text-2xl text-cream uppercase">
                    No photos in this set yet
                </p>
                <p class="mt-2 text-sm text-cream-dim">
                    Try another category — the full archive is always live.
                </p>
                <button
                    type="button"
                    class="mt-5 rounded-full bg-flame px-6 py-3 text-[10px] font-bold tracking-[0.2em] text-ink-950 uppercase"
                    @click="category = 'all'"
                >
                    Show all frames
                </button>
            </div>
        </div>
    </section>

    <section class="border-y border-cream/10 bg-ink-900 py-16">
        <div
            class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-6 px-5 text-center sm:flex-row sm:px-8 sm:text-left"
        >
            <div>
                <p class="text-[10px] font-bold tracking-[0.3em] text-flame uppercase">
                    Be in the next frame
                </p>
                <p class="mt-2 font-display text-3xl leading-tight text-cream uppercase">
                    Come to a show
                </p>
                <p class="mt-2 text-sm text-cream-dim">
                    The best photos start on the dancefloor. Check the calendar.
                </p>
            </div>
            <Link
                href="/events"
                class="inline-flex shrink-0 items-center gap-2 rounded-full bg-flame px-7 py-4 text-[11px] font-bold tracking-[0.2em] text-ink-950 uppercase transition-all hover:bg-cream"
            >
                Upcoming events
                <ArrowRight class="size-4" />
            </Link>
        </div>
    </section>

    <Teleport to="body">
        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="active"
                class="fixed inset-0 z-[100] flex flex-col bg-ink-950/97 backdrop-blur-sm"
                role="dialog"
                aria-modal="true"
                :aria-label="active.title"
            >
                <div
                    class="flex items-center justify-between gap-4 border-b border-cream/10 px-5 py-4 sm:px-8"
                >
                    <div class="min-w-0">
                        <p
                            class="text-[9px] font-bold tracking-[0.24em] text-flame uppercase"
                        >
                            {{ active.category }}
                        </p>
                        <p
                            class="truncate font-display text-lg tracking-wide text-cream uppercase"
                        >
                            {{ active.title }}
                        </p>
                    </div>
                    <div class="flex shrink-0 items-center gap-2">
                        <span
                            class="hidden text-[10px] tabular-nums tracking-[0.2em] text-cream-dim uppercase sm:inline"
                            >{{ (activeIndex ?? 0) + 1 }} /
                            {{ filtered.length }}</span
                        >
                        <button
                            type="button"
                            class="flex size-10 items-center justify-center rounded-full border border-cream/15 text-cream transition-colors hover:border-flame hover:text-flame"
                            aria-label="Close gallery"
                            @click="close"
                        >
                            <X class="size-5" />
                        </button>
                    </div>
                </div>

                <div class="relative flex flex-1 items-center justify-center overflow-hidden p-3 sm:p-8">
                    <button
                        type="button"
                        class="absolute left-2 z-10 flex size-11 items-center justify-center rounded-full border border-cream/15 bg-ink-950/60 text-cream backdrop-blur transition-colors hover:border-flame hover:text-flame sm:left-6 sm:size-12"
                        aria-label="Previous photo"
                        @click="step(-1)"
                    >
                        <ChevronLeft class="size-5" />
                    </button>
                    <img
                        :key="active.id"
                        :src="active.image_path"
                        :alt="active.title"
                        class="max-h-full max-w-full rounded-sm object-contain shadow-2xl"
                    />
                    <button
                        type="button"
                        class="absolute right-2 z-10 flex size-11 items-center justify-center rounded-full border border-cream/15 bg-ink-950/60 text-cream backdrop-blur transition-colors hover:border-flame hover:text-flame sm:right-6 sm:size-12"
                        aria-label="Next photo"
                        @click="step(1)"
                    >
                        <ChevronRight class="size-5" />
                    </button>
                </div>

                <div
                    class="flex items-center justify-between gap-4 border-t border-cream/10 px-5 py-4 text-[10px] tracking-[0.18em] text-cream-dim uppercase sm:px-8"
                >
                    <span class="flex items-center gap-2">
                        <ArrowLeft class="size-3" /> <ArrowRight class="size-3" />
                        Use arrow keys
                    </span>
                    <span v-if="active.credit" class="truncate">
                        Photo: {{ active.credit }}
                    </span>
                    <span v-else>Islandoz Finest archive</span>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
