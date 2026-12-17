<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, CalendarDays, Clock, MapPin, Ticket } from '@lucide/vue';
import { computed, ref } from 'vue';
import GenreMarquee from '@/components/public/GenreMarquee.vue';
import PageHero from '@/components/public/PageHero.vue';
import {
    formatDay,
    formatLongDate,
    formatMonth,
    formatTicket,
    formatTime,
} from '@/lib/format';
import type { Event } from '@/types/models';

const props = defineProps<{
    upcoming: Event[];
    past: Event[];
}>();

const tab = ref<'upcoming' | 'past'>('upcoming');

const events = computed(() =>
    tab.value === 'upcoming' ? props.upcoming : props.past,
);
</script>

<template>
    <Head title="Events & Tickets">
        <meta
            name="description"
            content="See where DJ Patiz is playing next — upcoming club nights, festivals, weddings and brand events across Kenya and beyond."
        />
    </Head>

    <PageHero
        eyebrow="On the road"
        title="Live dates & takeovers"
        description="From Nairobi rooftops to festival main stages. Find the next DJ Patiz show, grab tickets and come ready to move."
    >
        <template #actions>
            <div class="flex flex-wrap gap-3">
                <Link
                    href="/booking"
                    class="group inline-flex items-center gap-3 rounded-full bg-flame px-7 py-4 text-[11px] font-bold tracking-[0.2em] text-ink-950 uppercase transition-all hover:bg-cream"
                >
                    Book a private date
                    <ArrowRight class="size-4" />
                </Link>
                <a
                    href="#dates"
                    class="inline-flex items-center gap-3 rounded-full border border-cream/25 px-7 py-4 text-[11px] font-bold tracking-[0.2em] text-cream uppercase transition-all hover:border-flame hover:text-flame"
                >
                    View the calendar
                </a>
            </div>
        </template>
    </PageHero>

    <GenreMarquee />

    <section id="dates" class="py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div
                class="flex flex-col justify-between gap-6 border-b border-cream/10 pb-6 sm:flex-row sm:items-center"
            >
                <div class="flex gap-2">
                    <button
                        type="button"
                        class="rounded-full px-5 py-2.5 text-[10px] font-bold tracking-[0.2em] uppercase transition-colors"
                        :class="
                            tab === 'upcoming'
                                ? 'bg-flame text-ink-950'
                                : 'border border-cream/15 text-cream-dim hover:text-cream'
                        "
                        @click="tab = 'upcoming'"
                    >
                        Upcoming ({{ upcoming.length }})
                    </button>
                    <button
                        type="button"
                        class="rounded-full px-5 py-2.5 text-[10px] font-bold tracking-[0.2em] uppercase transition-colors"
                        :class="
                            tab === 'past'
                                ? 'bg-flame text-ink-950'
                                : 'border border-cream/15 text-cream-dim hover:text-cream'
                        "
                        @click="tab = 'past'"
                    >
                        Past shows ({{ past.length }})
                    </button>
                </div>
                <p
                    class="text-[10px] tracking-[0.2em] text-cream-dim uppercase"
                >
                    All times EAT · Nairobi
                </p>
            </div>

            <div v-if="events.length" class="mt-8 space-y-4">
                <Link
                    v-for="event in events"
                    :key="event.id"
                    :href="`/events/${event.slug}`"
                    class="group grid overflow-hidden rounded-sm border border-cream/10 bg-ink-850 transition-all duration-500 hover:border-flame/40 hover:bg-ink-800 sm:grid-cols-[auto_1fr_auto]"
                >
                    <div class="relative h-48 overflow-hidden sm:h-auto sm:w-52">
                        <img
                            v-if="event.poster_image"
                            :src="event.poster_image"
                            :alt="event.title"
                            loading="lazy"
                            class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
                        />
                        <div
                            v-else
                            class="flex h-full items-center justify-center bg-gradient-to-br from-flame to-ink-900"
                        >
                            <span class="font-display text-5xl opacity-40"
                                >IF</span
                            >
                        </div>
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-ink-950/70 to-transparent sm:bg-gradient-to-r"
                        />
                    </div>

                    <div class="flex flex-col justify-center gap-3 p-5 sm:p-7">
                        <div class="flex flex-wrap items-center gap-4">
                            <span
                                v-if="event.is_featured"
                                class="rounded-full bg-flame/15 px-2.5 py-1 text-[9px] font-bold tracking-[0.18em] text-flame uppercase"
                                >Featured</span
                            >
                            <span
                                class="flex items-center gap-1.5 text-[10px] font-semibold tracking-[0.16em] text-flame uppercase"
                            >
                                <CalendarDays class="size-3.5" />
                                {{ formatLongDate(event.starts_at) }}
                            </span>
                        </div>
                        <h2
                            class="font-display text-2xl leading-tight tracking-wide text-cream uppercase transition-colors group-hover:text-flame sm:text-3xl"
                        >
                            {{ event.title }}
                        </h2>
                        <div
                            class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-cream-dim"
                        >
                            <span class="flex items-center gap-1.5">
                                <MapPin class="size-3.5 text-flame" />
                                {{ event.venue }} · {{ event.city }}
                            </span>
                            <span class="flex items-center gap-1.5">
                                <Clock class="size-3.5 text-flame" />
                                {{ formatTime(event.starts_at) }}
                            </span>
                        </div>
                    </div>

                    <div
                        class="flex items-center justify-between gap-4 border-t border-cream/10 p-5 sm:flex-col sm:justify-center sm:border-t-0 sm:border-l sm:p-7"
                    >
                        <div class="text-left sm:text-center">
                            <p
                                class="font-display text-2xl text-cream sm:text-3xl"
                            >
                                {{ formatDay(event.starts_at) }}
                            </p>
                            <p
                                class="text-[9px] tracking-[0.24em] text-flame uppercase"
                            >
                                {{ formatMonth(event.starts_at) }}
                            </p>
                        </div>
                        <div class="text-right sm:text-center">
                            <p
                                class="text-[9px] tracking-[0.18em] text-cream-dim uppercase"
                            >
                                {{
                                    event.is_free
                                        ? 'Free entry'
                                        : event.ticket_price
                                          ? 'Tickets'
                                          : 'Entry'
                                }}
                            </p>
                            <p class="mt-1 text-sm font-semibold text-cream">
                                {{
                                    formatTicket(
                                        event.ticket_price,
                                        event.is_free,
                                    )
                                }}
                            </p>
                        </div>
                        <span
                            class="flex size-10 items-center justify-center rounded-full border border-cream/20 text-cream-dim transition-all group-hover:border-flame group-hover:bg-flame group-hover:text-ink-950"
                        >
                            <ArrowRight class="size-4" />
                        </span>
                    </div>
                </Link>
            </div>

            <div
                v-else
                class="mt-8 flex flex-col items-center rounded-sm border border-dashed border-cream/15 bg-ink-850 px-6 py-20 text-center"
            >
                <Ticket class="size-10 text-flame" />
                <p class="mt-5 font-display text-2xl text-cream uppercase">
                    {{ tab === 'upcoming' ? 'No dates announced yet' : 'No past shows yet' }}
                </p>
                <p class="mt-2 max-w-md text-sm text-cream-dim">
                    {{
                        tab === 'upcoming'
                            ? 'The next run of dates is being locked in. Check back soon or join the mailing list for first access.'
                            : 'Past events will appear here as the calendar fills up.'
                    }}
                </p>
                <Link
                    href="/booking"
                    class="mt-6 inline-flex items-center gap-2 rounded-full bg-flame px-6 py-3 text-[10px] font-bold tracking-[0.2em] text-ink-950 uppercase"
                >
                    Enquire about a date
                </Link>
            </div>
        </div>
    </section>

    <section class="border-y border-cream/10 bg-ink-900 py-16">
        <div
            class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-6 px-5 text-center sm:flex-row sm:px-8 sm:text-left"
        >
            <div>
                <p
                    class="text-[10px] font-bold tracking-[0.3em] text-flame uppercase"
                >
                    Private bookings
                </p>
                <h2
                    class="mt-2 font-display text-3xl leading-tight text-cream uppercase sm:text-4xl"
                >
                    Want Patiz at your event?
                </h2>
                <p class="mt-2 max-w-xl text-sm text-cream-dim">
                    Weddings, corporate nights and private parties are booked
                    directly through the team.
                </p>
            </div>
            <Link
                href="/booking"
                class="group inline-flex shrink-0 items-center gap-3 rounded-full bg-flame px-7 py-4 text-[11px] font-bold tracking-[0.2em] text-ink-950 uppercase transition-all hover:bg-cream"
            >
                Check availability
                <ArrowRight
                    class="size-4 transition-transform group-hover:translate-x-1"
                />
            </Link>
        </div>
    </section>
</template>
