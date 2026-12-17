<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    ArrowRight,
    CalendarDays,
    Check,
    Clock,
    Mail,
    MapPin,
    Phone,
    Sparkles,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import InputError from '@/components/InputError.vue';
import PageHero from '@/components/public/PageHero.vue';

const props = defineProps<{
    eventTypes: string[];
}>();

const form = useForm({
    name: '',
    email: '',
    phone: '',
    event_type: props.eventTypes[0] ?? 'Other',
    event_date: '',
    venue: '',
    city: 'Nairobi',
    guests: '',
    budget: '',
    message: '',
});

const today = computed(() => new Date().toISOString().slice(0, 10));

function submit(): void {
    form.post('/booking', {
        preserveScroll: true,
        onSuccess: () => form.reset('name', 'email', 'phone', 'venue', 'guests', 'budget', 'message'),
    });
}

const assurances = [
    'Reply within 24 hours, usually much faster',
    'No obligation quote tailored to your date',
    'DJ, MC, sound and lighting available',
    '50% deposit confirms and holds the date',
];

const process = [
    {
        icon: CalendarDays,
        title: 'Share the basics',
        text: 'Date, venue, crowd size and the kind of night you are planning.',
    },
    {
        icon: Sparkles,
        title: 'Get a tailored quote',
        text: 'We come back with availability, a package and a clear price.',
    },
    {
        icon: Check,
        title: 'Lock the date',
        text: 'A deposit secures the calendar and the planning begins.',
    },
];
</script>

<template>
    <Head title="Book the DJ">
        <meta
            name="description"
            content="Check DJ Patiz availability for clubs, weddings, corporate events, festivals and private parties. Request a tailored quote in under a minute."
        />
    </Head>

    <PageHero
        eyebrow="Bookings"
        title="Let's lock your date"
        description="Tell us about the event and the team will come back with availability and a tailored quote. Weddings, clubs, corporate nights and private parties."
    >
        <template #actions>
            <div
                class="flex flex-wrap items-center gap-5 text-[10px] tracking-[0.18em] text-cream-dim uppercase"
            >
                <span class="flex items-center gap-2">
                    <Clock class="size-4 text-flame" />
                    Replies within 24 hours
                </span>
                <a
                    href="tel:0705407130"
                    class="flex items-center gap-2 transition-colors hover:text-flame"
                >
                    <Phone class="size-4 text-flame" />
                    0705 407 130
                </a>
            </div>
        </template>
    </PageHero>

    <section class="py-16 sm:py-24">
        <div
            class="mx-auto grid max-w-7xl gap-10 px-5 sm:px-8 lg:grid-cols-[1.25fr_0.75fr] lg:gap-14"
        >
            <div
                class="rounded-sm border border-cream/10 bg-ink-850 p-6 sm:p-9"
            >
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p
                            class="text-[10px] font-bold tracking-[0.3em] text-flame uppercase"
                        >
                            Booking request
                        </p>
                        <h2
                            class="mt-2 font-display text-3xl tracking-wide text-cream uppercase sm:text-4xl"
                        >
                            Tell us about the night
                        </h2>
                    </div>
                    <span
                        class="hidden rounded-full border border-cream/15 px-3 py-1.5 text-[9px] font-semibold tracking-[0.16em] text-cream-dim uppercase sm:block"
                        >Step 1 of 1</span
                    >
                </div>

                <form class="mt-8 space-y-6" @submit.prevent="submit">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label
                                for="booking-name"
                                class="text-[10px] font-bold tracking-[0.2em] text-cream-dim uppercase"
                                >Full name *</label
                            >
                            <input
                                id="booking-name"
                                v-model="form.name"
                                type="text"
                                required
                                autocomplete="name"
                                placeholder="Jane Wanjiku"
                                class="mt-2 w-full rounded-sm border border-cream/15 bg-ink-950/60 px-4 py-3 text-sm text-cream placeholder:text-cream-dim/40 focus:border-flame focus:ring-1 focus:ring-flame focus:outline-none"
                            />
                            <InputError :message="form.errors.name" class="mt-1.5" />
                        </div>
                        <div>
                            <label
                                for="booking-email"
                                class="text-[10px] font-bold tracking-[0.2em] text-cream-dim uppercase"
                                >Email *</label
                            >
                            <input
                                id="booking-email"
                                v-model="form.email"
                                type="email"
                                required
                                autocomplete="email"
                                placeholder="you@email.com"
                                class="mt-2 w-full rounded-sm border border-cream/15 bg-ink-950/60 px-4 py-3 text-sm text-cream placeholder:text-cream-dim/40 focus:border-flame focus:ring-1 focus:ring-flame focus:outline-none"
                            />
                            <InputError :message="form.errors.email" class="mt-1.5" />
                        </div>
                        <div>
                            <label
                                for="booking-phone"
                                class="text-[10px] font-bold tracking-[0.2em] text-cream-dim uppercase"
                                >Phone / WhatsApp *</label
                            >
                            <input
                                id="booking-phone"
                                v-model="form.phone"
                                type="tel"
                                required
                                autocomplete="tel"
                                placeholder="+254 7xx xxx xxx"
                                class="mt-2 w-full rounded-sm border border-cream/15 bg-ink-950/60 px-4 py-3 text-sm text-cream placeholder:text-cream-dim/40 focus:border-flame focus:ring-1 focus:ring-flame focus:outline-none"
                            />
                            <InputError :message="form.errors.phone" class="mt-1.5" />
                        </div>
                        <div>
                            <label
                                for="booking-date"
                                class="text-[10px] font-bold tracking-[0.2em] text-cream-dim uppercase"
                                >Event date *</label
                            >
                            <input
                                id="booking-date"
                                v-model="form.event_date"
                                type="date"
                                required
                                :min="today"
                                class="mt-2 w-full rounded-sm border border-cream/15 bg-ink-950/60 px-4 py-3 text-sm text-cream focus:border-flame focus:ring-1 focus:ring-flame focus:outline-none [color-scheme:dark]"
                            />
                            <InputError
                                :message="form.errors.event_date"
                                class="mt-1.5"
                            />
                        </div>
                    </div>

                    <div>
                        <p
                            class="text-[10px] font-bold tracking-[0.2em] text-cream-dim uppercase"
                        >
                            Event type *
                        </p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <button
                                v-for="type in eventTypes"
                                :key="type"
                                type="button"
                                class="rounded-full border px-4 py-2 text-[10px] font-semibold tracking-[0.12em] uppercase transition-colors"
                                :class="
                                    form.event_type === type
                                        ? 'border-flame bg-flame text-ink-950'
                                        : 'border-cream/15 text-cream-dim hover:border-flame/50 hover:text-cream'
                                "
                                @click="form.event_type = type"
                            >
                                {{ type }}
                            </button>
                        </div>
                        <InputError
                            :message="form.errors.event_type"
                            class="mt-1.5"
                        />
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label
                                for="booking-venue"
                                class="text-[10px] font-bold tracking-[0.2em] text-cream-dim uppercase"
                                >Venue</label
                            >
                            <input
                                id="booking-venue"
                                v-model="form.venue"
                                type="text"
                                placeholder="Venue or 'not decided yet'"
                                class="mt-2 w-full rounded-sm border border-cream/15 bg-ink-950/60 px-4 py-3 text-sm text-cream placeholder:text-cream-dim/40 focus:border-flame focus:ring-1 focus:ring-flame focus:outline-none"
                            />
                            <InputError :message="form.errors.venue" class="mt-1.5" />
                        </div>
                        <div>
                            <label
                                for="booking-city"
                                class="text-[10px] font-bold tracking-[0.2em] text-cream-dim uppercase"
                                >City</label
                            >
                            <input
                                id="booking-city"
                                v-model="form.city"
                                type="text"
                                placeholder="Nairobi"
                                class="mt-2 w-full rounded-sm border border-cream/15 bg-ink-950/60 px-4 py-3 text-sm text-cream placeholder:text-cream-dim/40 focus:border-flame focus:ring-1 focus:ring-flame focus:outline-none"
                            />
                            <InputError :message="form.errors.city" class="mt-1.5" />
                        </div>
                        <div>
                            <label
                                for="booking-guests"
                                class="text-[10px] font-bold tracking-[0.2em] text-cream-dim uppercase"
                                >Expected guests</label
                            >
                            <input
                                id="booking-guests"
                                v-model="form.guests"
                                type="number"
                                min="1"
                                placeholder="250"
                                class="mt-2 w-full rounded-sm border border-cream/15 bg-ink-950/60 px-4 py-3 text-sm text-cream placeholder:text-cream-dim/40 focus:border-flame focus:ring-1 focus:ring-flame focus:outline-none"
                            />
                            <InputError :message="form.errors.guests" class="mt-1.5" />
                        </div>
                        <div>
                            <label
                                for="booking-budget"
                                class="text-[10px] font-bold tracking-[0.2em] text-cream-dim uppercase"
                                >Budget (KES)</label
                            >
                            <input
                                id="booking-budget"
                                v-model="form.budget"
                                type="number"
                                min="0"
                                placeholder="Optional"
                                class="mt-2 w-full rounded-sm border border-cream/15 bg-ink-950/60 px-4 py-3 text-sm text-cream placeholder:text-cream-dim/40 focus:border-flame focus:ring-1 focus:ring-flame focus:outline-none"
                            />
                            <InputError :message="form.errors.budget" class="mt-1.5" />
                        </div>
                    </div>

                    <div>
                        <label
                            for="booking-message"
                            class="text-[10px] font-bold tracking-[0.2em] text-cream-dim uppercase"
                            >Tell us more</label
                        >
                        <textarea
                            id="booking-message"
                            v-model="form.message"
                            rows="4"
                            placeholder="The vibe, the crowd, must-play songs, technical needs…"
                            class="mt-2 w-full resize-none rounded-sm border border-cream/15 bg-ink-950/60 px-4 py-3 text-sm text-cream placeholder:text-cream-dim/40 focus:border-flame focus:ring-1 focus:ring-flame focus:outline-none"
                        />
                        <InputError :message="form.errors.message" class="mt-1.5" />
                    </div>

                    <div
                        class="flex flex-col gap-4 border-t border-cream/10 pt-6 sm:flex-row sm:items-center sm:justify-between"
                    >
                        <p class="text-[10px] tracking-[0.14em] text-cream-dim uppercase">
                            * Required · Your details stay private
                        </p>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="group inline-flex items-center justify-center gap-3 rounded-full bg-flame px-8 py-4 text-[11px] font-bold tracking-[0.2em] text-ink-950 uppercase transition-all hover:bg-cream disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            {{ form.processing ? 'Sending…' : 'Send request' }}
                            <ArrowRight
                                v-if="!form.processing"
                                class="size-4 transition-transform group-hover:translate-x-1"
                            />
                        </button>
                    </div>
                </form>
            </div>

            <aside class="space-y-5">
                <div class="rounded-sm border border-cream/10 bg-ink-900 p-6">
                    <p
                        class="text-[10px] font-bold tracking-[0.28em] text-flame uppercase"
                    >
                        What happens next
                    </p>
                    <ul class="mt-5 space-y-5">
                        <li
                            v-for="step in process"
                            :key="step.title"
                            class="flex gap-4"
                        >
                            <span
                                class="flex size-9 shrink-0 items-center justify-center rounded-full bg-flame/10 text-flame"
                            >
                                <component :is="step.icon" class="size-4" />
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-cream">
                                    {{ step.title }}
                                </p>
                                <p class="mt-1 text-xs leading-relaxed text-cream-dim">
                                    {{ step.text }}
                                </p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="rounded-sm border border-cream/10 bg-ink-850 p-6">
                    <p
                        class="text-[10px] font-bold tracking-[0.28em] text-flame uppercase"
                    >
                        Good to know
                    </p>
                    <ul class="mt-4 space-y-2.5">
                        <li
                            v-for="item in assurances"
                            :key="item"
                            class="flex items-start gap-2.5 text-sm text-cream-dim"
                        >
                            <Check class="mt-0.5 size-4 shrink-0 text-flame" />
                            {{ item }}
                        </li>
                    </ul>
                </div>

                <div class="rounded-sm border border-cream/10 bg-ink-900 p-6">
                    <p
                        class="text-[10px] font-bold tracking-[0.28em] text-flame uppercase"
                    >
                        Prefer to talk?
                    </p>
                    <div class="mt-4 space-y-3 text-sm text-cream-dim">
                        <a
                            href="tel:0705407130"
                            class="flex items-center gap-3 transition-colors hover:text-flame"
                        >
                            <Phone class="size-4 text-flame" /> 0705 407 130
                        </a>
                        <a
                            href="mailto:bookings@djpatiz.com"
                            class="flex items-center gap-3 transition-colors hover:text-flame"
                        >
                            <Mail class="size-4 text-flame" /> bookings@djpatiz.com
                        </a>
                        <p class="flex items-center gap-3">
                            <MapPin class="size-4 text-flame" /> Westlands, Nairobi
                        </p>
                        <p class="flex items-center gap-3">
                            <Users class="size-4 text-flame" /> Available across East Africa
                        </p>
                    </div>
                    <Link
                        href="/contact"
                        class="mt-5 inline-flex items-center gap-2 text-[10px] font-bold tracking-[0.2em] text-flame uppercase hover:text-cream"
                    >
                        Send a general message
                        <ArrowRight class="size-3.5" />
                    </Link>
                </div>
            </aside>
        </div>
    </section>
</template>
