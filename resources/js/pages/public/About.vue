<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, Check, Disc3, Quote, Star } from '@lucide/vue';
import PageHero from '@/components/public/PageHero.vue';
import SectionHeading from '@/components/public/SectionHeading.vue';
import TestimonialCard from '@/components/public/TestimonialCard.vue';
import type { GalleryImage, Testimonial } from '@/types/models';

defineProps<{
    testimonials: Testimonial[];
    gallery: GalleryImage[];
    mixesCount: number;
    eventsCount: number;
    siteImages: Record<string, string>;
}>();

const timeline = [
    {
        year: '2014',
        title: 'First residency in Isiolo',
        text: 'Started spinning at local parties and a weekly lounge residency, learning the craft on vinyl and a borrowed controller.',
    },
    {
        year: '2016',
        title: 'Nairobi club circuit',
        text: 'Moved to Nairobi and became a regular on the Westlands and Kilimani nightlife circuit, opening for touring DJs.',
    },
    {
        year: '2018',
        title: 'Radio mix show',
        text: 'Launched a weekly reggae mix show, building a loyal listenership and a reputation for forward-facing roots selections.',
    },
    {
        year: '2020',
        title: 'Livestream era',
        text: 'Took the party online during the shutdown, producing weekly livestreams that reached tens of thousands of viewers.',
    },
    {
        year: '2022',
        title: 'Weddings & corporate',
        text: 'Expanded into full-service events — weddings, launches and activations — adding MC and production to the offer.',
    },
    {
        year: '2024',
        title: 'Islandoz Finest collective',
        text: 'Launched the Islandoz Finest brand and collective, curating lineups that spotlight Kenyan selectors.',
    },
    {
        year: '2026',
        title: 'International dates',
        text: 'Took the sound to Kampala, Dar es Salaam and Dubai, with a busy 2027 diary already taking shape.',
    },
];

const sound = [
    {
        genre: 'Roots Reggae',
        text: 'From Bob Marley and Burning Spear to the new roots wave — anthems and deep cuts that keep the floor moving.',
    },
    {
        genre: 'Dancehall',
        text: 'Hard riddims, fast chats and the latest Jamaican and Afro-dancehall heat.',
    },
    {
        genre: 'Dub & Lovers Rock',
        text: 'Deep echo, heavy bass and smooth lovers rock for the late-night, close-quarters moments.',
    },
    {
        genre: 'Ska & Old School',
        text: 'Two-tone ska, rocksteady and old-school reggae classics: every generation gets a moment.',
    },
];

const rider = [
    '2 × Pioneer CDJ-3000 (or CDJ-2000NXS2)',
    '1 × Pioneer DJM-A9 (or DJM-900NXS2)',
    'Active booth monitor at ear height',
    '2 × Shure SM58 wireless mics',
    'Stable power with surge protection',
    'Table height 90–100 cm, minimum 2 m wide',
];

const included = [
    'Pre-event planning call and playlist brief',
    'Full set preparation and backup music library',
    'MC duties and programme coordination',
    'Coordination with sound and lighting teams',
    'Backup controller and redundancy on site',
    'Clean, family-friendly options on request',
];
</script>

<template>
    <Head title="About DJ Patiz">
        <meta
            name="description"
            content="Meet DJ Patiz — Nairobi-based Reggae DJ, selector and MC from Isiolo. Over a decade of club nights, weddings, brand events and East African reggae culture."
        />
    </Head>

    <PageHero
        eyebrow="The man behind the decks"
        title="Selector. Showman. Storyteller."
        description="Born in Isiolo, built in Nairobi. For over a decade DJ Patiz has been turning rooms into dancefloors with a sound rooted in reggae and built for the dancefloor."
    />

    <section class="relative py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div class="grid items-start gap-14 lg:grid-cols-[0.9fr_1.1fr]">
                <div class="relative" v-reveal>
                    <div
                        class="aspect-[4/5] overflow-hidden rounded-sm border border-cream/15"
                    >
                        <img
                            :src="siteImages.about || '/images/about.jpg'"
                            alt="DJ Patiz portrait"
                            class="h-full w-full object-cover"
                        />
                    </div>
                    <div
                        class="absolute -right-4 -bottom-5 hidden rounded-sm bg-flame px-6 py-5 text-ink-950 shadow-2xl sm:block"
                    >
                        <p class="font-display text-4xl leading-none">2.4M</p>
                        <p
                            class="mt-1 text-[9px] font-bold tracking-[0.22em] uppercase"
                        >
                            Mix streams
                        </p>
                    </div>
                </div>

                <div v-reveal>
                    <SectionHeading
                        eyebrow="The story"
                        title="Music first. Always."
                    />
                    <div class="mt-6 space-y-5 text-sm leading-relaxed text-cream-dim sm:text-base">
                        <p>
                            DJ Patiz — real name Patrick — grew up in Isiolo
                            surrounded by radio, cassettes and the kind of
                            family gatherings where the music never stopped. He
                            picked up his first controller at 19, talked his way
                            into a lounge residency, and never looked back.
                        </p>
                        <p>
                            A move to Nairobi put him in front of bigger rooms
                            and more demanding crowds. He built a reputation on
                            two things: immaculate transitions and an almost
                            uncanny ability to read a room. That combination
                            took him from club booths to wedding stages, brand
                            activations and festival main stages.
                        </p>
                        <p>
                            Today he performs as DJ Patiz under the
                            <span class="font-semibold text-cream"
                                >Islandoz Finest</span
                            >
                            banner — a nod to home and a standard for the sound:
                            warm, bold, deeply East African and rooted in
                            reggae, ready for anywhere in the world.
                        </p>
                    </div>

                    <div
                        class="mt-8 grid grid-cols-2 gap-4 border-t border-cream/10 pt-8 sm:grid-cols-4"
                    >
                        <div>
                            <p class="font-display text-3xl text-flame">12+</p>
                            <p
                                class="mt-1 text-[9px] tracking-[0.2em] text-cream-dim uppercase"
                            >
                                Years active
                            </p>
                        </div>
                        <div>
                            <p class="font-display text-3xl text-flame">
                                {{ eventsCount }}
                            </p>
                            <p
                                class="mt-1 text-[9px] tracking-[0.2em] text-cream-dim uppercase"
                            >
                                Events listed
                            </p>
                        </div>
                        <div>
                            <p class="font-display text-3xl text-flame">
                                {{ mixesCount }}
                            </p>
                            <p
                                class="mt-1 text-[9px] tracking-[0.2em] text-cream-dim uppercase"
                            >
                                Mixes released
                            </p>
                        </div>
                        <div>
                            <p class="font-display text-3xl text-flame">4.9</p>
                            <p
                                class="mt-1 text-[9px] tracking-[0.2em] text-cream-dim uppercase"
                            >
                                Average rating
                            </p>
                        </div>
                    </div>

                    <blockquote
                        class="mt-8 border-l-2 border-flame pl-5 text-sm leading-relaxed text-cream italic"
                    >
                        “The best DJs don't just play songs — they tell the
                        room a story it didn't know it needed.”
                    </blockquote>
                </div>
            </div>
        </div>
    </section>

    <!-- Sound -->
    <section class="border-y border-cream/10 bg-ink-900 py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <SectionHeading
                eyebrow="The sound"
                title="Four corners of the floor"
                description="Every set is built around the room — but these are the sounds that shaped the journey."
            />
            <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div
                    v-for="(item, index) in sound"
                    :key="item.genre"
                    class="group relative overflow-hidden rounded-sm border border-cream/10 bg-ink-850 p-6 transition-colors hover:border-flame/40"
                    v-reveal
                >
                    <span
                        class="font-display text-5xl text-cream/10 transition-colors group-hover:text-flame/20"
                        >0{{ index + 1 }}</span
                    >
                    <h3
                        class="mt-4 font-display text-xl tracking-wide text-cream uppercase"
                    >
                        {{ item.genre }}
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-cream-dim">
                        {{ item.text }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Timeline -->
    <section class="py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <SectionHeading
                eyebrow="The journey"
                title="From Isiolo to everywhere"
                description="A decade of milestones, residencies and rooms that shaped the sound."
            />
            <div class="mt-12 grid gap-x-12 gap-y-8 md:grid-cols-2">
                <div
                    v-for="item in timeline"
                    :key="item.year"
                    class="group relative grid grid-cols-[auto_1fr] gap-5 border-t border-cream/10 pt-6"
                    v-reveal
                >
                    <span
                        class="font-display text-2xl text-flame sm:text-3xl"
                        >{{ item.year }}</span
                    >
                    <div>
                        <h3
                            class="font-display text-lg tracking-wide text-cream uppercase"
                        >
                            {{ item.title }}
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-cream-dim">
                            {{ item.text }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Rider -->
    <section class="border-y border-cream/10 bg-ink-900 py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div class="grid gap-12 lg:grid-cols-[0.9fr_1.1fr]">
                <div>
                    <SectionHeading
                        eyebrow="On the night"
                        title="The technical rider"
                        description="A clean, consistent setup means more time for the music. Here is what keeps the show running."
                    />
                    <div class="mt-8 flex flex-wrap gap-3">
                        <span
                            class="rounded-full border border-cream/15 px-4 py-2 text-[10px] tracking-[0.16em] text-cream-dim uppercase"
                            >Boiler-ready</span
                        >
                        <span
                            class="rounded-full border border-cream/15 px-4 py-2 text-[10px] tracking-[0.16em] text-cream-dim uppercase"
                            >File formats: WAV / AIFF / MP3</span
                        >
                        <span
                            class="rounded-full border border-cream/15 px-4 py-2 text-[10px] tracking-[0.16em] text-cream-dim uppercase"
                            >Backup controller on site</span
                        >
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-sm border border-cream/10 bg-ink-850 p-6">
                        <h3
                            class="flex items-center gap-2 font-display text-lg tracking-wide text-cream uppercase"
                        >
                            <Disc3 class="size-4 text-flame" />
                            Sound setup
                        </h3>
                        <ul class="mt-4 space-y-3">
                            <li
                                v-for="item in rider"
                                :key="item"
                                class="flex items-start gap-2.5 text-sm text-cream-dim"
                            >
                                <Check
                                    class="mt-0.5 size-4 shrink-0 text-flame"
                                />
                                {{ item }}
                            </li>
                        </ul>
                    </div>
                    <div class="rounded-sm border border-cream/10 bg-ink-850 p-6">
                        <h3
                            class="flex items-center gap-2 font-display text-lg tracking-wide text-cream uppercase"
                        >
                            <Star class="size-4 fill-flame text-flame" />
                            Always included
                        </h3>
                        <ul class="mt-4 space-y-3">
                            <li
                                v-for="item in included"
                                :key="item"
                                class="flex items-start gap-2.5 text-sm text-cream-dim"
                            >
                                <Check
                                    class="mt-0.5 size-4 shrink-0 text-flame"
                                />
                                {{ item }}
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <SectionHeading
                eyebrow="In their words"
                title="Trusted by the people who book him"
                align="center"
            />
            <div class="mt-12 grid gap-5 md:grid-cols-3">
                <TestimonialCard
                    v-for="testimonial in testimonials"
                    :key="testimonial.id"
                    :testimonial="testimonial"
                />
            </div>
        </div>
    </section>

    <section class="border-t border-cream/10 bg-ink-900 py-16">
        <div
            class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-6 px-5 sm:flex-row sm:px-8"
        >
            <div class="flex items-center gap-4">
                <Quote class="size-8 text-flame" />
                <p
                    class="max-w-xl font-display text-2xl leading-tight tracking-wide text-cream uppercase sm:text-3xl"
                >
                    Ready to put this energy in your room?
                </p>
            </div>
            <Link
                href="/booking"
                class="group inline-flex shrink-0 items-center gap-3 rounded-full bg-flame px-7 py-4 text-[11px] font-bold tracking-[0.2em] text-ink-950 uppercase transition-all hover:bg-cream"
            >
                Book DJ Patiz
                <ArrowRight
                    class="size-4 transition-transform group-hover:translate-x-1"
                />
            </Link>
        </div>
    </section>
</template>
