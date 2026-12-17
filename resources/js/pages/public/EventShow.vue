<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowRight,
    CalendarDays,
    Clock,
    Copy,
    MapPin,
    Ticket,
} from '@lucide/vue';
import { ref } from 'vue';
import EventCard from '@/components/public/EventCard.vue';
import { useCountdown } from '@/composables/useCountdown';
import {
    formatDay,
    formatLongDate,
    formatMonth,
    formatTicket,
    formatTime,
} from '@/lib/format';
import type { Event } from '@/types/models';

const props = defineProps<{
    event: Event;
    related: Event[];
}>();

const countdown = useCountdown(props.event.starts_at);
const copied = ref(false);

async function copyLink(): Promise<void> {
    try {
        await navigator.clipboard.writeText(window.location.href);
        copied.value = true;
        setTimeout(() => (copied.value = false), 2000);
    } catch {
        copied.value = false;
    }
}

const mapsUrl = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(
    `${props.event.venue}, ${props.event.city}`,
)}`;

const isPast = new Date(props.event.starts_at).getTime() < Date.now();
</script>

<template>
    <Head :title="event.title">
        <meta
            name="description"
            :content="`${event.title} at ${event.venue}, ${event.city} on ${formatLongDate(event.starts_at)}. ${event.description}`"
        />
    </Head>

    <section class="relative overflow-hidden pt-28 pb-16 sm:pt-36">
        <div class="absolute inset-0">
            <img
                v-if="event.poster_image"
                :src="event.poster_image"
                alt=""
                class="h-full w-full object-cover"
            />
            <div class="absolute inset-0 bg-ink-950/80" />
            <div
                class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-950/60 to-ink-950/80"
            />
            <div class="absolute inset-0 bg-grid opacity-30" />
        </div>

        <div class="relative mx-auto max-w-7xl px-5 sm:px-8">
            <Link
                href="/events"
                class="inline-flex items-center gap-2 text-[10px] font-semibold tracking-[0.2em] text-cream-dim uppercase transition-colors hover:text-flame"
            >
                <ArrowLeft class="size-3.5" />
                All events
            </Link>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <span
                    class="rounded-full bg-flame px-3 py-1.5 text-[9px] font-bold tracking-[0.2em] text-ink-950 uppercase"
                    >{{ isPast ? 'Past show' : 'Upcoming' }}</span
                >
                <span
                    class="rounded-full border border-cream/20 bg-ink-950/40 px-3 py-1.5 text-[9px] font-semibold tracking-[0.2em] text-cream uppercase backdrop-blur"
                    >{{
                        formatTicket(event.ticket_price, event.is_free)
                    }}</span
                >
                <span
                    v-if="!isPast && !countdown.isPast.value"
                    class="text-[10px] tabular-nums tracking-[0.14em] text-cream-dim uppercase"
                >
                    In {{ countdown.days.value }}d
                    {{ countdown.hours.value }}h
                    {{ countdown.minutes.value }}m
                </span>
            </div>

            <h1
                class="mt-5 max-w-4xl font-display text-[clamp(2.6rem,7vw,5.5rem)] leading-[0.9] tracking-wide text-cream uppercase"
            >
                {{ event.title }}
            </h1>

            <div
                class="mt-6 flex flex-wrap items-center gap-x-7 gap-y-3 text-sm text-cream-dim"
            >
                <span class="flex items-center gap-2">
                    <CalendarDays class="size-4 text-flame" />
                    {{ formatLongDate(event.starts_at) }}
                </span>
                <span class="flex items-center gap-2">
                    <Clock class="size-4 text-flame" />
                    {{ formatTime(event.starts_at) }}
                    <template v-if="event.ends_at">
                        – {{ formatTime(event.ends_at) }}
                    </template>
                </span>
                <span class="flex items-center gap-2">
                    <MapPin class="size-4 text-flame" />
                    {{ event.venue }}, {{ event.city }}
                </span>
            </div>
        </div>
    </section>

    <section class="relative pb-20 sm:pb-28">
        <div
            class="mx-auto grid max-w-7xl gap-10 px-5 sm:px-8 lg:grid-cols-[1.5fr_1fr]"
        >
            <div>
                <div class="rounded-sm border border-cream/10 bg-ink-850 p-6 sm:p-8">
                    <p
                        class="text-[10px] font-bold tracking-[0.3em] text-flame uppercase"
                    >
                        About the night
                    </p>
                    <p
                        class="mt-4 text-sm leading-relaxed whitespace-pre-line text-cream-dim sm:text-base"
                    >
                        {{ event.description }}
                    </p>

                    <div class="mt-8 grid gap-4 border-t border-cream/10 pt-6 sm:grid-cols-3">
                        <div>
                            <p
                                class="text-[9px] tracking-[0.2em] text-cream-dim uppercase"
                            >
                                Doors
                            </p>
                            <p class="mt-1 text-sm font-semibold text-cream">
                                {{ formatTime(event.starts_at) }}
                            </p>
                        </div>
                        <div>
                            <p
                                class="text-[9px] tracking-[0.2em] text-cream-dim uppercase"
                            >
                                Venue
                            </p>
                            <p class="mt-1 text-sm font-semibold text-cream">
                                {{ event.venue }}
                            </p>
                        </div>
                        <div>
                            <p
                                class="text-[9px] tracking-[0.2em] text-cream-dim uppercase"
                            >
                                City
                            </p>
                            <p class="mt-1 text-sm font-semibold text-cream">
                                {{ event.city }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div
                        class="rounded-sm border border-cream/10 bg-ink-850 p-6"
                    >
                        <p
                            class="text-[10px] font-bold tracking-[0.24em] text-flame uppercase"
                        >
                            What to expect
                        </p>
                        <ul class="mt-4 space-y-2.5 text-sm text-cream-dim">
                            <li class="flex gap-2">
                                <span class="text-flame">✦</span> A full
                                reggae set built for the room
                            </li>
                            <li class="flex gap-2">
                                <span class="text-flame">✦</span> Roots reggae,
                                dancehall, dub and more
                            </li>
                            <li class="flex gap-2">
                                <span class="text-flame">✦</span> Doors open
                                one hour before the set
                            </li>
                            <li class="flex gap-2">
                                <span class="text-flame">✦</span> Dress code:
                                smart casual
                            </li>
                        </ul>
                    </div>

                    <div
                        class="rounded-sm border border-cream/10 bg-ink-850 p-6"
                    >
                        <p
                            class="text-[10px] font-bold tracking-[0.24em] text-flame uppercase"
                        >
                            Getting there
                        </p>
                        <p class="mt-4 text-sm leading-relaxed text-cream-dim">
                            {{ event.venue }} in {{ event.city }}. Use the map
                            link for directions, or reach out to the team for
                            table reservations and group tickets.
                        </p>
                        <a
                            :href="mapsUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-4 inline-flex items-center gap-2 text-[10px] font-bold tracking-[0.18em] text-flame uppercase hover:text-cream"
                        >
                            Open in maps
                            <ArrowRight class="size-3.5" />
                        </a>
                    </div>
                </div>
            </div>

            <aside class="lg:sticky lg:top-28 lg:self-start">
                <div
                    class="overflow-hidden rounded-sm border border-flame/30 bg-ink-850"
                >
                    <div class="bg-flame px-6 py-5 text-ink-950">
                        <p
                            class="text-[9px] font-bold tracking-[0.28em] uppercase"
                        >
                            {{ isPast ? 'This event has ended' : 'Get your spot' }}
                        </p>
                        <p class="mt-2 font-display text-3xl uppercase">
                            {{ event.title }}
                        </p>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-4 border-b border-cream/10 pb-5">
                            <div
                                class="flex shrink-0 flex-col items-center bg-cream px-4 py-2 text-ink-950"
                            >
                                <span class="font-display text-3xl leading-none">{{
                                    formatDay(event.starts_at)
                                }}</span>
                                <span
                                    class="text-[9px] font-bold tracking-[0.18em] uppercase"
                                    >{{ formatMonth(event.starts_at) }}</span
                                >
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-cream">
                                    {{ formatTime(event.starts_at) }}
                                    <template v-if="event.ends_at">
                                        – {{ formatTime(event.ends_at) }}
                                    </template>
                                </p>
                                <p class="mt-1 text-xs text-cream-dim">
                                    {{ event.venue }}, {{ event.city }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between py-5">
                            <div>
                                <p
                                    class="text-[9px] tracking-[0.2em] text-cream-dim uppercase"
                                >
                                    {{ event.is_free ? 'Entry' : 'Ticket price' }}
                                </p>
                                <p class="mt-1 font-display text-2xl text-cream">
                                    {{
                                        formatTicket(
                                            event.ticket_price,
                                            event.is_free,
                                        )
                                    }}
                                </p>
                            </div>
                            <Ticket class="size-7 text-flame/60" />
                        </div>

                        <a
                            v-if="event.ticket_url && !isPast && !event.is_free"
                            :href="event.ticket_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="group flex w-full items-center justify-center gap-3 rounded-full bg-flame px-6 py-4 text-[11px] font-bold tracking-[0.2em] text-ink-950 uppercase transition-all hover:bg-cream"
                        >
                            Buy tickets
                            <ArrowRight
                                class="size-4 transition-transform group-hover:translate-x-1"
                            />
                        </a>
                        <Link
                            v-else-if="!isPast"
                            href="/booking"
                            class="group flex w-full items-center justify-center gap-3 rounded-full bg-flame px-6 py-4 text-[11px] font-bold tracking-[0.2em] text-ink-950 uppercase transition-all hover:bg-cream"
                        >
                            {{ event.is_free ? 'RSVP — Free entry' : 'Enquire / RSVP' }}
                            <ArrowRight
                                class="size-4 transition-transform group-hover:translate-x-1"
                            />
                        </Link>
                        <Link
                            v-else
                            href="/events"
                            class="flex w-full items-center justify-center gap-3 rounded-full border border-cream/20 px-6 py-4 text-[11px] font-bold tracking-[0.2em] text-cream uppercase transition-all hover:border-flame hover:text-flame"
                        >
                            Browse upcoming shows
                        </Link>

                        <button
                            type="button"
                            class="mt-3 flex w-full items-center justify-center gap-2 rounded-full border border-cream/15 px-6 py-3 text-[10px] font-semibold tracking-[0.18em] text-cream-dim uppercase transition-colors hover:border-flame/50 hover:text-flame"
                            @click="copyLink"
                        >
                            <Copy class="size-3.5" />
                            {{ copied ? 'Link copied' : 'Share this event' }}
                        </button>
                    </div>
                </div>

                <div
                    class="mt-4 rounded-sm border border-cream/10 bg-ink-900 p-5 text-center"
                >
                    <p class="text-[10px] tracking-[0.2em] text-cream-dim uppercase">
                        Private booking?
                    </p>
                    <a
                        href="tel:0705407130"
                        class="mt-2 block font-display text-xl text-cream hover:text-flame"
                        >0705 407 130</a
                    >
                    <a
                        href="mailto:bookings@djpatiz.com"
                        class="mt-1 block text-xs text-flame hover:text-cream"
                        >bookings@djpatiz.com</a
                    >
                </div>
            </aside>
        </div>

        <div
            v-if="related.length"
            class="mx-auto mt-20 max-w-7xl px-5 sm:px-8"
        >
            <div class="flex items-end justify-between gap-4">
                <h2
                    class="font-display text-2xl tracking-wide text-cream uppercase sm:text-3xl"
                >
                    More upcoming shows
                </h2>
                <Link
                    href="/events"
                    class="text-[10px] font-bold tracking-[0.2em] text-flame uppercase hover:text-cream"
                    >View all</Link
                >
            </div>
            <div class="mt-6 grid gap-5 md:grid-cols-3">
                <EventCard
                    v-for="item in related"
                    :key="item.id"
                    :event="item"
                />
            </div>
        </div>
    </section>
</template>
