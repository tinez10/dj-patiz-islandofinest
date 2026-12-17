<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ExternalLink, Play } from '@lucide/vue';
import { computed, ref } from 'vue';
import PageHero from '@/components/public/PageHero.vue';
import { formatCount } from '@/lib/format';
import type { Mix } from '@/types/models';

const props = defineProps<{
    videos: Mix[];
    years: number[];
    genres: string[];
}>();

const year = ref<number | 'all'>('all');
const genre = ref<string>('all');

const filtered = computed(() =>
    props.videos.filter(
        (video) =>
            (year.value === 'all' || video.year === year.value) &&
            (genre.value === 'all' || video.genre === genre.value),
    ),
);

const featured = computed(() => props.videos[0] ?? null);

function reset(): void {
    year.value = 'all';
    genre.value = 'all';
}
</script>

<template>
    <Head title="Video Mixes">
        <meta
            name="description"
            content="Watch DJ Patiz video mixes, live set recordings, rooftop sessions and event aftermovies."
        />
    </Head>

    <PageHero
        eyebrow="Video mixes"
        title="See the set, not just the sound"
        description="Live recordings, rooftop sessions and aftermovies from the road. Every visual mix is catalogued here."
    >
        <template #actions>
            <div
                class="flex flex-wrap items-center gap-5 text-[10px] tracking-[0.18em] text-cream-dim uppercase"
            >
                <span class="flex items-center gap-2">
                    <Play class="size-4 text-flame" />
                    {{ videos.length }} videos
                </span>
                <span>New visuals monthly</span>
            </div>
        </template>
    </PageHero>

    <section v-if="featured" class="pt-16 sm:pt-24">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <a
                :href="featured.media_url ?? '#'"
                target="_blank"
                rel="noopener noreferrer"
                class="group relative block overflow-hidden rounded-sm border border-cream/15"
            >
                <div class="aspect-[16/9] max-h-[34rem] overflow-hidden">
                    <img
                        v-if="featured.cover_image"
                        :src="featured.cover_image"
                        :alt="featured.title"
                        class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
                    />
                    <div
                        v-else
                        class="h-full w-full bg-gradient-to-br from-flame via-gold to-ink-950"
                    />
                </div>
                <div
                    class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-950/30 to-transparent"
                />
                <div class="absolute inset-0 flex items-center justify-center">
                    <span
                        class="flex size-24 items-center justify-center rounded-full border border-cream/30 bg-ink-950/40 text-cream backdrop-blur transition-all duration-500 group-hover:scale-110 group-hover:bg-flame group-hover:text-ink-950"
                    >
                        <Play class="ml-1 size-8" />
                    </span>
                </div>
                <div class="absolute inset-x-0 bottom-0 p-6 sm:p-10">
                    <div class="flex flex-wrap items-center gap-3">
                        <span
                            class="rounded-full bg-flame px-3 py-1.5 text-[9px] font-bold tracking-[0.2em] text-ink-950 uppercase"
                            >Latest release</span
                        >
                        <span
                            class="text-[10px] tracking-[0.2em] text-cream-dim uppercase"
                            >{{ featured.genre }} · {{ featured.year }} ·
                            {{ featured.duration }}</span
                        >
                    </div>
                    <h2
                        class="mt-3 font-display text-[clamp(1.8rem,5vw,3.5rem)] leading-tight tracking-wide text-cream uppercase"
                    >
                        {{ featured.title }}
                    </h2>
                    <p class="mt-2 max-w-2xl text-sm text-cream-dim">
                        {{ featured.description }}
                    </p>
                    <div
                        class="mt-4 flex items-center gap-4 text-[10px] tracking-[0.16em] text-cream-dim uppercase"
                    >
                        <span>{{ formatCount(featured.plays_count) }} views</span>
                        <span class="flex items-center gap-1 text-flame"
                            >Watch now <ExternalLink class="size-3" />
                        </span>
                    </div>
                </div>
            </a>
        </div>
    </section>

    <section class="py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div
                class="flex flex-col gap-5 border-b border-cream/10 pb-8 lg:flex-row lg:items-center lg:justify-between"
            >
                <div class="flex flex-wrap items-center gap-2">
                    <span
                        class="mr-2 text-[10px] font-bold tracking-[0.22em] text-cream-dim uppercase"
                        >Year</span
                    >
                    <button
                        type="button"
                        class="rounded-full px-4 py-2 text-[10px] font-bold tracking-[0.16em] uppercase transition-colors"
                        :class="
                            year === 'all'
                                ? 'bg-flame text-ink-950'
                                : 'border border-cream/15 text-cream-dim hover:border-flame/50 hover:text-cream'
                        "
                        @click="year = 'all'"
                    >
                        All
                    </button>
                    <button
                        v-for="item in years"
                        :key="item"
                        type="button"
                        class="rounded-full px-4 py-2 text-[10px] font-bold tracking-[0.16em] uppercase transition-colors"
                        :class="
                            year === item
                                ? 'bg-flame text-ink-950'
                                : 'border border-cream/15 text-cream-dim hover:border-flame/50 hover:text-cream'
                        "
                        @click="year = item"
                    >
                        {{ item }}
                    </button>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span
                        class="mr-2 text-[10px] font-bold tracking-[0.22em] text-cream-dim uppercase"
                        >Genre</span
                    >
                    <button
                        type="button"
                        class="rounded-full px-4 py-2 text-[10px] font-bold tracking-[0.16em] uppercase transition-colors"
                        :class="
                            genre === 'all'
                                ? 'bg-cream text-ink-950'
                                : 'border border-cream/15 text-cream-dim hover:border-flame/50 hover:text-cream'
                        "
                        @click="genre = 'all'"
                    >
                        All
                    </button>
                    <button
                        v-for="item in genres"
                        :key="item"
                        type="button"
                        class="rounded-full px-4 py-2 text-[10px] font-bold tracking-[0.16em] uppercase transition-colors"
                        :class="
                            genre === item
                                ? 'bg-cream text-ink-950'
                                : 'border border-cream/15 text-cream-dim hover:border-flame/50 hover:text-cream'
                        "
                        @click="genre = item"
                    >
                        {{ item }}
                    </button>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-between">
                <p class="text-[10px] tracking-[0.2em] text-cream-dim uppercase">
                    {{ filtered.length }}
                    {{ filtered.length === 1 ? 'video' : 'videos' }}
                </p>
                <button
                    v-if="year !== 'all' || genre !== 'all'"
                    type="button"
                    class="text-[10px] font-bold tracking-[0.18em] text-flame uppercase hover:text-cream"
                    @click="reset"
                >
                    Clear filters
                </button>
            </div>

            <div
                v-if="filtered.length"
                class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-3"
            >
                <a
                    v-for="video in filtered"
                    :key="video.id"
                    :href="video.media_url ?? '#'"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="group overflow-hidden rounded-sm border border-cream/10 bg-ink-850 transition-all duration-500 hover:border-flame/40"
                    v-reveal
                >
                    <div class="relative aspect-video overflow-hidden">
                        <img
                            v-if="video.cover_image"
                            :src="video.cover_image"
                            :alt="video.title"
                            loading="lazy"
                            class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
                        />
                        <div
                            v-else
                            class="h-full w-full bg-gradient-to-br from-flame via-gold to-ink-950"
                        />
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-ink-950/80 via-transparent to-transparent"
                        />
                        <span
                            class="absolute top-3 left-3 rounded-full bg-ink-950/70 px-2.5 py-1 text-[9px] font-semibold tracking-[0.16em] text-cream uppercase backdrop-blur"
                            >{{ video.genre }}</span
                        >
                        <span
                            class="absolute right-3 bottom-3 rounded-sm bg-ink-950/80 px-2 py-1 text-[10px] tabular-nums text-cream"
                            >{{ video.duration }}</span
                        >
                        <span
                            class="absolute top-1/2 left-1/2 flex size-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border border-cream/30 bg-ink-950/40 text-cream backdrop-blur transition-all duration-500 group-hover:scale-110 group-hover:bg-flame group-hover:text-ink-950"
                        >
                            <Play class="ml-0.5 size-5" />
                        </span>
                    </div>
                    <div class="p-5">
                        <div
                            class="flex items-center justify-between text-[10px] tracking-[0.16em] text-cream-dim uppercase"
                        >
                            <span>{{ video.year }}</span>
                            <span
                                >{{ formatCount(video.plays_count) }} views</span
                            >
                        </div>
                        <h3
                            class="mt-2 font-display text-lg leading-tight tracking-wide text-cream uppercase transition-colors group-hover:text-flame"
                        >
                            {{ video.title }}
                        </h3>
                        <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-cream-dim">
                            {{ video.description }}
                        </p>
                    </div>
                </a>
            </div>

            <div
                v-else
                class="mt-6 flex flex-col items-center rounded-sm border border-dashed border-cream/15 bg-ink-850 px-6 py-20 text-center"
            >
                <Play class="size-9 text-flame" />
                <p class="mt-4 font-display text-2xl text-cream uppercase">
                    No videos in this lane yet
                </p>
                <p class="mt-2 text-sm text-cream-dim">
                    Try another filter combination.
                </p>
                <button
                    type="button"
                    class="mt-5 rounded-full bg-flame px-6 py-3 text-[10px] font-bold tracking-[0.2em] text-ink-950 uppercase"
                    @click="reset"
                >
                    Show all videos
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
                    Audio only
                </p>
                <p class="mt-2 font-display text-3xl leading-tight text-cream uppercase">
                    Want the full mixes?
                </p>
                <p class="mt-2 text-sm text-cream-dim">
                    Stream every audio mix in the browser, free.
                </p>
            </div>
            <Link
                href="/mixes"
                class="inline-flex shrink-0 items-center gap-2 rounded-full border border-cream/25 px-7 py-4 text-[11px] font-bold tracking-[0.2em] text-cream uppercase transition-all hover:border-flame hover:text-flame"
            >
                Audio mixes
            </Link>
        </div>
    </section>
</template>
