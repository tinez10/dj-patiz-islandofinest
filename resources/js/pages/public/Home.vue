<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    ArrowUpRight,
    CalendarDays,
    Disc3,
    MapPin,
    Play,
} from '@lucide/vue';
import { computed } from 'vue';
import EventCard from '@/components/public/EventCard.vue';
import GenreMarquee from '@/components/public/GenreMarquee.vue';
import MixCard from '@/components/public/MixCard.vue';
import ProductCard from '@/components/public/ProductCard.vue';
import SectionHeading from '@/components/public/SectionHeading.vue';
import ServiceIcon from '@/components/public/ServiceIcon.vue';
import TestimonialCard from '@/components/public/TestimonialCard.vue';
import { useCountdown } from '@/composables/useCountdown';
import {
    formatDay,
    formatMonth,
    formatPrice,
    formatTime,
} from '@/lib/format';
import type {
    Event,
    GalleryImage,
    Mix,
    Product,
    Service,
    Testimonial,
} from '@/types/models';

const props = defineProps<{
    events: Event[];
    featuredMixes: Mix[];
    latestVideo: Mix | null;
    gallery: GalleryImage[];
    products: Product[];
    services: Service[];
    testimonials: Testimonial[];
    siteImages: Record<string, string>;
}>();

const nextEvent = computed(() => props.events[0] ?? null);
const countdown = useCountdown(
    nextEvent.value?.starts_at ?? new Date().toISOString(),
);

const featuredServices = computed(() => props.services.slice(0, 3));
const galleryPreview = computed(() => props.gallery.slice(0, 7));
const video = computed(() => props.latestVideo);
</script>

<template>
    <Head title="Islandoz Finest">
        <meta
            name="description"
            content="DJ Patiz (Islandoz Finest) is a Nairobi-based Reggae DJ and selector bringing roots reggae, dancehall, dub and lovers rock to clubs, weddings and brand events across Kenya."
        />
    </Head>

    <!-- Hero -->
    <section
        class="relative flex min-h-[100svh] items-center overflow-hidden pt-28 pb-16 lg:pt-36 lg:pb-24"
    >
        <div class="absolute inset-0 bg-grid opacity-40" />
        <div
            class="absolute top-1/4 -left-40 h-[30rem] w-[30rem] rounded-full bg-flame/15 blur-[140px]"
        />
        <div
            class="absolute right-0 bottom-0 h-[28rem] w-[28rem] rounded-full bg-gold/10 blur-[140px]"
        />
        <p
            class="text-outline pointer-events-none absolute -right-10 top-1/2 hidden -translate-y-1/2 rotate-90 font-display text-[10rem] tracking-wide uppercase opacity-20 select-none xl:block"
            aria-hidden="true"
        >
            Finest
        </p>

        <div
            class="relative mx-auto grid w-full max-w-7xl items-center gap-14 px-5 sm:px-8 lg:grid-cols-[1.05fr_0.95fr] lg:gap-10"
        >
            <div class="relative z-10">
                <p
                    class="flex items-center gap-3 text-[11px] font-medium tracking-[0.35em] text-flame uppercase"
                >
                    <span class="h-px w-8 bg-flame/70" />
                    Nairobi · Kenya
                </p>

                <h1
                    class="mt-6 font-display text-[clamp(3.6rem,10vw,7.5rem)] leading-[0.85] tracking-wide uppercase"
                >
                    <span class="block text-cream">The sound of</span>
                    <span class="block text-flame">Islandoz</span>
                    <span class="block text-cream">Finest</span>
                </h1>

                <p
                    class="mt-7 max-w-xl text-sm leading-relaxed text-cream-dim sm:text-base"
                >
                    DJ Patiz is a Nairobi-based Reggae DJ, selector and MC
                    moving crowds across roots reggae, dancehall, dub and
                    lovers rock. Club nights, weddings, brand takeovers — if
                    the room needs a soundtrack, he brings it.
                </p>

                <div class="mt-9 flex flex-wrap items-center gap-4">
                    <Link
                        href="/booking"
                        class="group inline-flex items-center gap-3 rounded-full bg-flame px-7 py-4 text-[11px] font-bold tracking-[0.2em] text-ink-950 uppercase transition-all hover:bg-cream"
                    >
                        Book the DJ
                        <ArrowRight
                            class="size-4 transition-transform group-hover:translate-x-1"
                        />
                    </Link>
                    <Link
                        href="/mixes"
                        class="group inline-flex items-center gap-3 rounded-full border border-cream/25 px-7 py-4 text-[11px] font-bold tracking-[0.2em] text-cream uppercase transition-all hover:border-flame hover:text-flame"
                    >
                        <Disc3 class="size-4" />
                        Listen to mixes
                    </Link>
                </div>

                <dl
                    class="mt-12 grid max-w-lg grid-cols-3 divide-x divide-cream/10 border-t border-cream/10 pt-6"
                >
                    <div class="pr-4">
                        <dt class="font-display text-3xl text-cream sm:text-4xl">
                            12+
                        </dt>
                        <dd
                            class="mt-1 text-[9px] font-medium tracking-[0.22em] text-cream-dim uppercase"
                        >
                            Years on decks
                        </dd>
                    </div>
                    <div class="px-4">
                        <dt class="font-display text-3xl text-cream sm:text-4xl">
                            800+
                        </dt>
                        <dd
                            class="mt-1 text-[9px] font-medium tracking-[0.22em] text-cream-dim uppercase"
                        >
                            Events played
                        </dd>
                    </div>
                    <div class="pl-4">
                        <dt class="font-display text-3xl text-cream sm:text-4xl">
                            2.4M
                        </dt>
                        <dd
                            class="mt-1 text-[9px] font-medium tracking-[0.22em] text-cream-dim uppercase"
                        >
                            Mix streams
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="relative mx-auto w-full max-w-lg lg:max-w-none">
                <div
                    class="relative aspect-[4/5] overflow-hidden rounded-sm border border-cream/15"
                >
                    <img
                        :src="siteImages.hero || '/images/hero.jpg'"
                        alt="DJ Patiz performing live in Nairobi"
                        class="h-full w-full object-cover"
                    />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-950/10 to-ink-950/30"
                    />
                    <div
                        class="absolute inset-x-0 top-0 flex items-center justify-between p-5"
                    >
                        <span
                            class="rounded-full border border-cream/25 bg-ink-950/40 px-3 py-1.5 text-[9px] font-semibold tracking-[0.24em] text-cream uppercase backdrop-blur"
                            >Est. 2014 · Isiolo</span
                        >
                        <span
                            class="flex items-center gap-2 rounded-full bg-flame px-3 py-1.5 text-[9px] font-bold tracking-[0.2em] text-ink-950 uppercase"
                        >
                            <span
                                class="size-1.5 animate-pulse rounded-full bg-ink-950"
                            />
                            Booking 2027
                        </span>
                    </div>

                    <div
                        class="absolute inset-x-0 bottom-0 p-5 sm:p-6"
                    >
                        <Link
                            v-if="nextEvent"
                            :href="`/events/${nextEvent.slug}`"
                            class="group block rounded-sm border border-cream/15 bg-ink-950/70 p-4 backdrop-blur-md transition-colors hover:border-flame/60 sm:p-5"
                        >
                            <div class="flex items-center justify-between">
                                <span
                                    class="text-[9px] font-bold tracking-[0.28em] text-flame uppercase"
                                    >Next up</span
                                >
                                <span
                                    class="text-[10px] tabular-nums text-cream-dim"
                                >
                                    <template v-if="!countdown.isPast.value">
                                        {{ countdown.days.value }}d
                                        {{ countdown.hours.value }}h
                                        {{ countdown.minutes.value }}m
                                    </template>
                                    <template v-else>Live now</template>
                                </span>
                            </div>
                            <div class="mt-2 flex items-center gap-4">
                                <div
                                    class="flex shrink-0 flex-col items-center justify-center bg-cream px-3 py-1.5 text-ink-950"
                                >
                                    <span
                                        class="font-display text-xl leading-none"
                                        >{{ formatDay(nextEvent.starts_at) }}</span
                                    >
                                    <span
                                        class="text-[8px] font-bold tracking-[0.18em] uppercase"
                                        >{{ formatMonth(nextEvent.starts_at) }}</span
                                    >
                                </div>
                                <div class="min-w-0">
                                    <p
                                        class="truncate font-display text-lg leading-tight tracking-wide text-cream uppercase"
                                    >
                                        {{ nextEvent.title }}
                                    </p>
                                    <p
                                        class="mt-1 flex items-center gap-1.5 truncate text-[11px] text-cream-dim"
                                    >
                                        <MapPin class="size-3 shrink-0 text-flame" />
                                        {{ nextEvent.venue }},
                                        {{ nextEvent.city }}
                                        · {{ formatTime(nextEvent.starts_at) }}
                                    </p>
                                </div>
                                <ArrowUpRight
                                    class="ml-auto size-4 shrink-0 text-cream-dim transition-all group-hover:-translate-y-0.5 group-hover:translate-x-0.5 group-hover:text-flame"
                                />
                            </div>
                        </Link>
                    </div>
                </div>

                <div
                    class="absolute -top-7 -left-7 hidden size-28 animate-spin-slow items-center justify-center rounded-full border border-flame/40 bg-ink-950 sm:flex"
                >
                    <svg viewBox="0 0 100 100" class="size-full">
                        <defs>
                            <path
                                id="hero-circle"
                                d="M50,50 m-37,0 a37,37 0 1,1 74,0 a37,37 0 1,1 -74,0"
                            />
                        </defs>
                        <text
                            class="fill-flame text-[9.5px] font-semibold tracking-[0.38em] uppercase"
                        >
                            <textPath href="#hero-circle">
                                DJ Patiz · Islandoz Finest ·
                            </textPath>
                        </text>
                    </svg>
                    <Disc3
                        class="absolute size-7 text-flame"
                        aria-hidden="true"
                    />
                </div>

                <div
                    class="absolute -right-4 -bottom-4 hidden rounded-sm border border-cream/10 bg-ink-900 px-5 py-4 shadow-2xl sm:block"
                >
                    <p
                        class="text-[9px] tracking-[0.24em] text-cream-dim uppercase"
                    >
                        Home base
                    </p>
                    <p class="mt-1 font-display text-lg text-cream uppercase">
                        Westlands, Nairobi
                    </p>
                </div>
            </div>
        </div>

        <a
            href="#upcoming"
            class="absolute bottom-5 left-1/2 hidden -translate-x-1/2 flex-col items-center gap-2 text-cream-dim transition-colors hover:text-flame lg:flex"
        >
            <span class="text-[9px] tracking-[0.3em] uppercase">Scroll</span>
            <span class="h-8 w-px bg-gradient-to-b from-flame to-transparent" />
        </a>
    </section>

    <GenreMarquee />

    <!-- Upcoming events -->
    <section id="upcoming" class="relative py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div
                class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end"
            >
                <SectionHeading
                    eyebrow="On the road"
                    title="Upcoming events"
                    description="Catch DJ Patiz live across Nairobi and beyond. Tickets, venues and set times — all in one place."
                />
                <Link
                    href="/events"
                    class="group inline-flex shrink-0 items-center gap-2 text-[11px] font-bold tracking-[0.2em] text-flame uppercase"
                >
                    All events
                    <ArrowRight
                        class="size-4 transition-transform group-hover:translate-x-1"
                    />
                </Link>
            </div>

            <div
                v-if="events.length"
                class="mt-12 grid gap-6 md:grid-cols-2"
            >
                <EventCard
                    v-for="event in events"
                    :key="event.id"
                    :event="event"
                    v-reveal
                />
            </div>
            <div
                v-else
                class="mt-12 rounded-sm border border-dashed border-cream/15 bg-ink-850 p-12 text-center"
            >
                <CalendarDays class="mx-auto size-8 text-flame" />
                <p class="mt-4 font-display text-2xl text-cream uppercase">
                    New dates dropping soon
                </p>
                <p class="mt-2 text-sm text-cream-dim">
                    Join the mailing list below to hear about the next show
                    first.
                </p>
            </div>
        </div>
    </section>

    <!-- About -->
    <section class="relative overflow-hidden border-y border-cream/10 bg-ink-900 py-20 sm:py-28">
        <div
            class="absolute top-0 right-0 h-96 w-96 rounded-full bg-flame/10 blur-[120px]"
        />
        <div
            class="relative mx-auto grid max-w-7xl items-center gap-14 px-5 sm:px-8 lg:grid-cols-2"
        >
            <div class="relative" v-reveal>
                <div
                    class="relative aspect-[4/5] overflow-hidden rounded-sm border border-cream/15"
                >
                    <img
                        :src="siteImages.about || '/images/about.jpg'"
                        alt="Portrait of DJ Patiz"
                        loading="lazy"
                        class="h-full w-full object-cover"
                    />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-ink-950/80 to-transparent"
                    />
                    <div class="absolute bottom-6 left-6">
                        <p class="font-display text-4xl text-cream uppercase">
                            Patiz
                        </p>
                        <p
                            class="mt-1 text-[10px] tracking-[0.3em] text-flame uppercase"
                        >
                            Selector · MC · Curator
                        </p>
                    </div>
                </div>
                <div
                    class="absolute -right-4 top-8 hidden rounded-sm bg-flame px-5 py-4 text-ink-950 shadow-xl sm:block"
                >
                    <p class="font-display text-3xl leading-none">800+</p>
                    <p
                        class="mt-1 text-[9px] font-bold tracking-[0.2em] uppercase"
                    >
                        Sets played
                    </p>
                </div>
                <div
                    class="absolute -bottom-6 -left-4 hidden overflow-hidden rounded-sm border-4 border-ink-900 sm:block"
                >
                    <img
                        src="/images/gallery-2.jpg"
                        alt="DJ Patiz on the mixer"
                        loading="lazy"
                        class="size-40 object-cover"
                    />
                </div>
            </div>

            <div v-reveal>
                <SectionHeading
                    eyebrow="The story"
                    title="A selector first, a showman always"
                    description="Born in Isiolo, built in Nairobi. DJ Patiz has spent over a decade reading rooms — from intimate lounge sets to 5,000-person festival stages."
                />
                <p class="mt-5 max-w-xl text-sm leading-relaxed text-cream-dim">
                    His sound sits where Jamaican roots meet East African
                    soul: roots reggae, dancehall, dub, lovers rock, ska and
                    old-school riddims, stitched together with clean blends
                    and a crowd-first instinct. He is also a trusted MC and
                    event host, keeping programmes tight and energy high from
                    first entrance to last song.
                </p>
                <div class="mt-6 flex flex-wrap gap-2">
                    <span
                        v-for="genre in [
                            'Roots Reggae',
                            'Dancehall',
                            'Dub',
                            'Lovers Rock',
                            'Ska',
                            'Old School',
                        ]"
                        :key="genre"
                        class="rounded-full border border-cream/15 px-3 py-1.5 text-[10px] tracking-[0.14em] text-cream-dim uppercase"
                    >
                        {{ genre }}
                    </span>
                </div>
                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <Link
                        href="/about"
                        class="group inline-flex items-center gap-2 rounded-full border border-cream/25 px-6 py-3.5 text-[11px] font-bold tracking-[0.2em] text-cream uppercase transition-all hover:border-flame hover:text-flame"
                    >
                        More about Patiz
                        <ArrowRight
                            class="size-4 transition-transform group-hover:translate-x-1"
                        />
                    </Link>
                    <Link
                        href="/gallery"
                        class="text-[11px] font-semibold tracking-[0.18em] text-cream-dim uppercase transition-colors hover:text-flame"
                        >See the gallery</Link
                    >
                </div>
            </div>
        </div>
    </section>

    <!-- Featured mixes -->
    <section class="relative py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div
                class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end"
            >
                <SectionHeading
                    eyebrow="Audio"
                    title="Featured mixes"
                    description="Press play. New selections, live recordings and the mixes the dancefloor keeps asking for."
                />
                <Link
                    href="/mixes"
                    class="group inline-flex shrink-0 items-center gap-2 text-[11px] font-bold tracking-[0.2em] text-flame uppercase"
                >
                    All mixes
                    <ArrowRight
                        class="size-4 transition-transform group-hover:translate-x-1"
                    />
                </Link>
            </div>

            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <MixCard
                    v-for="mix in featuredMixes"
                    :key="mix.id"
                    :mix="mix"
                    v-reveal
                />
            </div>
        </div>
    </section>

    <!-- Video + services -->
    <section
        v-if="video"
        class="relative overflow-hidden border-y border-cream/10 bg-ink-900 py-20 sm:py-28"
    >
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div class="grid items-center gap-12 lg:grid-cols-[1.2fr_0.8fr]">
                <a
                    :href="video.media_url ?? '/videos'"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="group relative block overflow-hidden rounded-sm border border-cream/15"
                >
                    <div class="aspect-video overflow-hidden">
                        <img
                            v-if="video.cover_image"
                            :src="video.cover_image"
                            :alt="video.title"
                            loading="lazy"
                            class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
                        />
                    </div>
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-ink-950/90 via-ink-950/20 to-transparent"
                    />
                    <div
                        class="absolute inset-0 flex items-center justify-center"
                    >
                        <span
                            class="flex size-20 items-center justify-center rounded-full border border-cream/30 bg-ink-950/40 text-cream backdrop-blur transition-all duration-500 group-hover:scale-110 group-hover:bg-flame group-hover:text-ink-950"
                        >
                            <Play class="ml-1 size-7" />
                        </span>
                    </div>
                    <div class="absolute inset-x-0 bottom-0 p-5 sm:p-7">
                        <span
                            class="text-[9px] font-bold tracking-[0.28em] text-flame uppercase"
                            >Latest video · {{ video.duration }}</span
                        >
                        <p
                            class="mt-2 font-display text-2xl leading-tight text-cream uppercase sm:text-3xl"
                        >
                            {{ video.title }}
                        </p>
                    </div>
                </a>

                <div>
                    <SectionHeading
                        eyebrow="Visuals"
                        title="Watch the set"
                        description="Live recordings, rooftop sessions and aftermovies from the road."
                    />
                    <div class="mt-8 space-y-3">
                        <Link
                            v-for="item in services.slice(0, 3)"
                            :key="item.id"
                            href="/services"
                            class="group flex items-center gap-4 rounded-sm border border-cream/10 bg-ink-850 p-4 transition-colors hover:border-flame/40"
                        >
                            <span
                                class="flex size-11 shrink-0 items-center justify-center rounded-sm bg-flame/10 text-flame"
                            >
                                <ServiceIcon
                                    :icon="item.icon"
                                    class="size-5"
                                />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p
                                    class="text-sm font-semibold text-cream transition-colors group-hover:text-flame"
                                >
                                    {{ item.title }}
                                </p>
                                <p class="mt-0.5 text-xs text-cream-dim">
                                    From {{ formatPrice(item.starting_price) }}
                                </p>
                            </div>
                            <ArrowUpRight
                                class="size-4 shrink-0 text-cream-dim transition-colors group-hover:text-flame"
                            />
                        </Link>
                    </div>
                    <Link
                        href="/videos"
                        class="group mt-6 inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.2em] text-flame uppercase"
                    >
                        All video mixes
                        <ArrowRight
                            class="size-4 transition-transform group-hover:translate-x-1"
                        />
                    </Link>
                </div>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section class="relative py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <SectionHeading
                eyebrow="What I do"
                title="More than a DJ set"
                description="Full-service entertainment for nightlife, celebrations and brand moments — with sound, lighting and hosting handled end to end."
            />

            <div class="mt-12 grid gap-5 md:grid-cols-3">
                <Link
                    v-for="service in featuredServices"
                    :key="service.id"
                    href="/services"
                    class="group flex flex-col rounded-sm border border-cream/10 bg-ink-850 p-6 transition-all duration-500 hover:border-flame/40 hover:bg-ink-800"
                    v-reveal
                >
                    <span
                        class="flex size-12 items-center justify-center rounded-sm bg-flame/10 text-flame transition-colors group-hover:bg-flame group-hover:text-ink-950"
                    >
                        <ServiceIcon :icon="service.icon" class="size-6" />
                    </span>
                    <h3
                        class="mt-6 font-display text-xl tracking-wide text-cream uppercase"
                    >
                        {{ service.title }}
                    </h3>
                    <p class="mt-3 flex-1 text-sm leading-relaxed text-cream-dim">
                        {{ service.description }}
                    </p>
                    <div
                        class="mt-6 flex items-center justify-between border-t border-cream/10 pt-4"
                    >
                        <span
                            class="text-[10px] font-semibold tracking-[0.18em] text-flame uppercase"
                            >From
                            {{ formatPrice(service.starting_price) }}</span
                        >
                        <ArrowUpRight
                            class="size-4 text-cream-dim transition-colors group-hover:text-flame"
                        />
                    </div>
                </Link>
            </div>
        </div>
    </section>

    <!-- Gallery preview -->
    <section
        class="relative overflow-hidden border-y border-cream/10 bg-ink-900 py-20 sm:py-28"
    >
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div
                class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end"
            >
                <SectionHeading
                    eyebrow="In the room"
                    title="Scenes from the floor"
                    description="A look at the nights, the crowds and the moments between songs."
                />
                <Link
                    href="/gallery"
                    class="group inline-flex shrink-0 items-center gap-2 text-[11px] font-bold tracking-[0.2em] text-flame uppercase"
                >
                    Full gallery
                    <ArrowRight
                        class="size-4 transition-transform group-hover:translate-x-1"
                    />
                </Link>
            </div>

            <div class="mt-12 grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-4">
                <Link
                    v-for="(image, index) in galleryPreview"
                    :key="image.id"
                    href="/gallery"
                    class="group relative overflow-hidden rounded-sm border border-cream/10"
                    :class="
                        index === 0
                            ? 'col-span-2 row-span-2'
                            : index === 6
                              ? 'col-span-2'
                              : ''
                    "
                >
                    <div
                        class="h-full w-full"
                        :class="index === 0 ? 'aspect-square' : 'aspect-square'"
                    >
                        <img
                            :src="image.image_path"
                            :alt="image.title"
                            loading="lazy"
                            class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
                        />
                    </div>
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-ink-950/85 via-transparent to-transparent opacity-70 transition-opacity group-hover:opacity-100"
                    />
                    <div class="absolute inset-x-0 bottom-0 p-4">
                        <p
                            class="text-[9px] tracking-[0.2em] text-flame uppercase"
                        >
                            {{ image.category }}
                        </p>
                        <p
                            class="mt-1 font-display text-base leading-tight text-cream uppercase"
                        >
                            {{ image.title }}
                        </p>
                    </div>
                </Link>
                <Link
                    href="/gallery"
                    class="flex flex-col items-center justify-center gap-2 rounded-sm border border-dashed border-cream/20 bg-ink-850/50 p-4 text-center transition-colors hover:border-flame/60 hover:bg-ink-850"
                >
                    <span
                        class="flex size-10 items-center justify-center rounded-full border border-flame/40 text-flame"
                    >
                        <ArrowUpRight class="size-4" />
                    </span>
                    <span
                        class="text-[10px] font-semibold tracking-[0.18em] text-cream uppercase"
                        >View all</span
                    >
                </Link>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <SectionHeading
                eyebrow="Word on the street"
                title="What the rooms say"
                description="Wedding couples, venue managers and brand teams on working with DJ Patiz."
                align="center"
            />
            <div class="mt-12 grid gap-5 md:grid-cols-3">
                <TestimonialCard
                    v-for="testimonial in testimonials"
                    :key="testimonial.id"
                    :testimonial="testimonial"
                    v-reveal
                />
            </div>
        </div>
    </section>

    <!-- Merch -->
    <section class="border-y border-cream/10 bg-ink-900 py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div
                class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end"
            >
                <SectionHeading
                    eyebrow="Wear the sound"
                    title="Merchandise"
                    description="Limited Islandoz Finest pieces. Order online and pick up in Nairobi, or get it delivered countrywide."
                />
                <Link
                    href="/merchandise"
                    class="group inline-flex shrink-0 items-center gap-2 text-[11px] font-bold tracking-[0.2em] text-flame uppercase"
                >
                    Shop all
                    <ArrowRight
                        class="size-4 transition-transform group-hover:translate-x-1"
                    />
                </Link>
            </div>
            <div class="mt-12 grid grid-cols-2 gap-4 lg:grid-cols-4">
                <ProductCard
                    v-for="product in products"
                    :key="product.id"
                    :product="product"
                    v-reveal
                />
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="relative overflow-hidden py-20 sm:py-28">
        <div class="absolute inset-0">
            <img
                :src="siteImages.cta || '/images/gallery-4.jpg'"
                alt=""
                loading="lazy"
                class="h-full w-full object-cover"
            />
            <div
                class="absolute inset-0 bg-ink-950/80 backdrop-brightness-50"
            />
            <div class="absolute inset-0 bg-grid opacity-30" />
        </div>
        <div
            class="relative mx-auto flex max-w-4xl flex-col items-center px-5 text-center sm:px-8"
        >
            <p
                class="flex items-center gap-3 text-[11px] font-medium tracking-[0.35em] text-flame uppercase"
            >
                <span class="h-px w-8 bg-flame/70" />
                Let's work
                <span class="h-px w-8 bg-flame/70" />
            </p>
            <h2
                class="mt-6 font-display text-[clamp(2.4rem,7vw,5rem)] leading-[0.9] text-cream uppercase"
            >
                Make your next event
                <span class="text-flame">unforgettable</span>
            </h2>
            <p class="mt-6 max-w-xl text-sm leading-relaxed text-cream-dim sm:text-base">
                Weddings, club nights, corporate activations or private
                celebrations — tell us the date and vision, and we'll build the
                soundtrack around it.
            </p>
            <div class="mt-9 flex flex-wrap items-center justify-center gap-4">
                <Link
                    href="/booking"
                    class="group inline-flex items-center gap-3 rounded-full bg-flame px-8 py-4 text-[11px] font-bold tracking-[0.2em] text-ink-950 uppercase transition-all hover:bg-cream"
                >
                    Check availability
                    <ArrowRight
                        class="size-4 transition-transform group-hover:translate-x-1"
                    />
                </Link>
                <a
                    href="tel:0705407130"
                    class="inline-flex items-center gap-3 rounded-full border border-cream/30 px-8 py-4 text-[11px] font-bold tracking-[0.2em] text-cream uppercase transition-all hover:border-flame hover:text-flame"
                >
                    0705 407 130
                </a>
            </div>
        </div>
    </section>
</template>
