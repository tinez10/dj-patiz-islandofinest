<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowUpRight, Clock, MapPin } from '@lucide/vue';
import { formatDay, formatMonth, formatTicket, formatTime } from '@/lib/format';
import type { Event } from '@/types/models';

defineProps<{
    event: Event;
}>();

function day(value: string): string {
    return formatDay(value);
}

function month(value: string): string {
    return formatMonth(value);
}

function time(value: string): string {
    return formatTime(value);
}

function price(value: string | null, isFree: boolean): string {
    return formatTicket(value, isFree);
}
</script>

<template>
    <Link
        :href="`/events/${event.slug}`"
        class="group relative flex flex-col overflow-hidden rounded-sm border border-cream/10 bg-ink-850 transition-all duration-500 hover:border-flame/40 hover:bg-ink-800"
    >
        <div class="relative aspect-[16/10] overflow-hidden">
            <img
                v-if="event.poster_image"
                :src="event.poster_image"
                :alt="event.title"
                loading="lazy"
                class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
            />
            <div
                v-else
                class="flex h-full w-full items-center justify-center bg-gradient-to-br from-flame via-gold to-ink-950"
            >
                <span class="font-display text-5xl uppercase opacity-40">IF</span>
            </div>
            <div
                class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-950/20 to-transparent"
            />

            <div
                class="absolute top-4 left-4 flex flex-col items-center justify-center rounded-sm bg-cream px-3 py-2 text-ink-950 shadow-lg"
            >
                <span class="font-display text-2xl leading-none">{{
                    day(event.starts_at)
                }}</span>
                <span
                    class="text-[9px] font-bold tracking-[0.2em] uppercase"
                    >{{ month(event.starts_at) }}</span
                >
            </div>

            <span
                v-if="event.is_featured"
                class="absolute top-4 right-4 rounded-full bg-gradient-to-r from-flame via-gold to-reggae-red px-3 py-1 text-[9px] font-bold tracking-[0.2em] text-ink-950 uppercase"
                >Featured</span
            >

            <span
                class="absolute right-4 bottom-4 flex size-10 items-center justify-center rounded-full border border-cream/30 bg-ink-950/40 text-cream opacity-0 backdrop-blur-sm transition-all duration-500 group-hover:opacity-100"
            >
                <ArrowUpRight class="size-4" />
            </span>
        </div>

        <div class="flex flex-1 flex-col p-5">
            <div
                class="flex flex-wrap items-center gap-x-4 gap-y-1 text-[10px] font-medium tracking-[0.18em] text-flame uppercase"
            >
                <span class="flex items-center gap-1.5">
                    <MapPin class="size-3" />
                    {{ event.venue }}
                </span>
                <span class="flex items-center gap-1.5">
                    <Clock class="size-3" />
                    {{ time(event.starts_at) }}
                </span>
            </div>
            <h3
                class="mt-3 font-display text-xl leading-tight tracking-wide text-cream uppercase transition-colors group-hover:text-flame sm:text-2xl"
            >
                {{ event.title }}
            </h3>
            <p class="mt-2 text-sm text-cream-dim">{{ event.city }}</p>
            <div
                class="mt-4 flex items-center justify-between border-t border-cream/10 pt-3"
            >
                <span class="text-xs font-semibold text-cream">{{
                    price(event.ticket_price, event.is_free)
                }}</span>
                <span
                    class="text-[10px] tracking-[0.18em] text-cream-dim uppercase transition-colors group-hover:text-flame"
                    >Details →</span
                >
            </div>
        </div>
    </Link>
</template>
