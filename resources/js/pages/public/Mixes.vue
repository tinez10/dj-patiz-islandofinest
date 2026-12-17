<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Disc3, Headphones, Play } from '@lucide/vue';
import { computed, ref } from 'vue';
import GenreMarquee from '@/components/public/GenreMarquee.vue';
import MixCard from '@/components/public/MixCard.vue';
import PageHero from '@/components/public/PageHero.vue';
import type { Mix } from '@/types/models';

const props = defineProps<{
    mixes: Mix[];
    years: number[];
    genres: string[];
}>();

const year = ref<number | 'all'>('all');
const genre = ref<string>('all');

const filtered = computed(() =>
    props.mixes.filter(
        (mix) =>
            (year.value === 'all' || mix.year === year.value) &&
            (genre.value === 'all' || mix.genre === genre.value),
    ),
);

function reset(): void {
    year.value = 'all';
    genre.value = 'all';
}
</script>

<template>
    <Head title="Audio Mixes">
        <meta
            name="description"
            content="Stream DJ Patiz mixes — roots reggae, dancehall, dub, lovers rock and old-school reggae sets. New mixes every month."
        />
    </Head>

    <PageHero
        eyebrow="Audio mixes"
        title="Press play, lose track of time"
        description="Live recordings, studio sessions and radio mixes. Every set is free to stream right here in the browser."
    >
        <template #actions>
            <div
                class="flex flex-wrap items-center gap-5 text-[10px] tracking-[0.18em] text-cream-dim uppercase"
            >
                <span class="flex items-center gap-2">
                    <Headphones class="size-4 text-flame" />
                    {{ mixes.length }} mixes online
                </span>
                <span class="flex items-center gap-2">
                    <Disc3 class="size-4 text-flame" />
                    Updated monthly
                </span>
            </div>
        </template>
    </PageHero>

    <GenreMarquee />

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
                    {{ filtered.length === 1 ? 'mix' : 'mixes' }}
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
                class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
            >
                <MixCard
                    v-for="mix in filtered"
                    :key="mix.id"
                    :mix="mix"
                    v-reveal
                />
            </div>
            <div
                v-else
                class="mt-6 flex flex-col items-center rounded-sm border border-dashed border-cream/15 bg-ink-850 px-6 py-20 text-center"
            >
                <Play class="size-9 text-flame" />
                <p class="mt-4 font-display text-2xl text-cream uppercase">
                    No mixes in this lane yet
                </p>
                <p class="mt-2 text-sm text-cream-dim">
                    Try another year or genre — or clear the filters to see
                    everything.
                </p>
                <button
                    type="button"
                    class="mt-5 rounded-full bg-flame px-6 py-3 text-[10px] font-bold tracking-[0.2em] text-ink-950 uppercase"
                    @click="reset"
                >
                    Show all mixes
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
                    Watch the sets
                </p>
                <p class="mt-2 font-display text-3xl leading-tight text-cream uppercase">
                    Prefer visuals?
                </p>
                <p class="mt-2 text-sm text-cream-dim">
                    Rooftop sessions, live recordings and aftermovies are on the
                    video page.
                </p>
            </div>
            <Link
                href="/videos"
                class="inline-flex shrink-0 items-center gap-2 rounded-full border border-cream/25 px-7 py-4 text-[11px] font-bold tracking-[0.2em] text-cream uppercase transition-all hover:border-flame hover:text-flame"
            >
                Video mixes
            </Link>
        </div>
    </section>
</template>
