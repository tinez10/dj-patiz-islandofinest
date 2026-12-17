<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    ArrowRight,
    Clock,
    Mail,
    MapPin,
    MessageCircle,
    Phone,
    Send,
} from '@lucide/vue';
import InputError from '@/components/InputError.vue';
import PageHero from '@/components/public/PageHero.vue';
import SocialLinks from '@/components/public/SocialLinks.vue';

const form = useForm({
    name: '',
    email: '',
    phone: '',
    subject: '',
    message: '',
});

function submit(): void {
    form.post('/contact', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
}

const channels = [
    {
        icon: Phone,
        label: 'Call or WhatsApp',
        value: '0705 407 130',
        href: 'tel:0705407130',
        note: 'Fastest for date checks',
    },
    {
        icon: Mail,
        label: 'Email the team',
        value: 'bookings@djpatiz.com',
        href: 'mailto:bookings@djpatiz.com',
        note: 'Quotes, invoices and press',
    },
    {
        icon: MapPin,
        label: 'Based in',
        value: 'Westlands, Nairobi',
        href: 'https://www.google.com/maps/search/?api=1&query=Westlands%2C+Nairobi',
        note: 'Available across East Africa',
    },
];

const subjects = [
    'Booking enquiry',
    'Merch order',
    'Press & media',
    'Collaboration',
    'Something else',
];
</script>

<template>
    <Head title="Contact">
        <meta
            name="description"
            content="Get in touch with DJ Patiz and the Islandoz Finest team for bookings, press, merch and collaborations."
        />
    </Head>

    <PageHero
        eyebrow="Contact"
        title="Start the conversation"
        description="Bookings, press, merch or a simple question — the team reads every message. For date checks, WhatsApp is fastest."
    >
        <template #actions>
            <div class="flex flex-wrap gap-3">
                <a
                    href="https://wa.me/254705407130"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-2 rounded-full bg-flame px-7 py-4 text-[11px] font-bold tracking-[0.2em] text-ink-950 uppercase transition-all hover:bg-cream"
                >
                    <MessageCircle class="size-4" />
                    Chat on WhatsApp
                </a>
                <Link
                    href="/booking"
                    class="inline-flex items-center gap-2 rounded-full border border-cream/25 px-7 py-4 text-[11px] font-bold tracking-[0.2em] text-cream uppercase transition-all hover:border-flame hover:text-flame"
                >
                    Booking form
                    <ArrowRight class="size-4" />
                </Link>
            </div>
        </template>
    </PageHero>

    <section class="py-16 sm:py-24">
        <div
            class="mx-auto grid max-w-7xl gap-10 px-5 sm:px-8 lg:grid-cols-[1.15fr_0.85fr] lg:gap-14"
        >
            <div
                class="rounded-sm border border-cream/10 bg-ink-850 p-6 sm:p-9"
            >
                <p class="text-[10px] font-bold tracking-[0.3em] text-flame uppercase">
                    Send a message
                </p>
                <h2
                    class="mt-2 font-display text-3xl tracking-wide text-cream uppercase sm:text-4xl"
                >
                    What's on your mind?
                </h2>

                <form class="mt-8 space-y-6" @submit.prevent="submit">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label
                                for="contact-name"
                                class="text-[10px] font-bold tracking-[0.2em] text-cream-dim uppercase"
                                >Name *</label
                            >
                            <input
                                id="contact-name"
                                v-model="form.name"
                                type="text"
                                required
                                autocomplete="name"
                                placeholder="Your name"
                                class="mt-2 w-full rounded-sm border border-cream/15 bg-ink-950/60 px-4 py-3 text-sm text-cream placeholder:text-cream-dim/40 focus:border-flame focus:ring-1 focus:ring-flame focus:outline-none"
                            />
                            <InputError :message="form.errors.name" class="mt-1.5" />
                        </div>
                        <div>
                            <label
                                for="contact-email"
                                class="text-[10px] font-bold tracking-[0.2em] text-cream-dim uppercase"
                                >Email *</label
                            >
                            <input
                                id="contact-email"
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
                                for="contact-phone"
                                class="text-[10px] font-bold tracking-[0.2em] text-cream-dim uppercase"
                                >Phone <span class="normal-case">(optional)</span></label
                            >
                            <input
                                id="contact-phone"
                                v-model="form.phone"
                                type="tel"
                                autocomplete="tel"
                                placeholder="+254 7xx xxx xxx"
                                class="mt-2 w-full rounded-sm border border-cream/15 bg-ink-950/60 px-4 py-3 text-sm text-cream placeholder:text-cream-dim/40 focus:border-flame focus:ring-1 focus:ring-flame focus:outline-none"
                            />
                            <InputError :message="form.errors.phone" class="mt-1.5" />
                        </div>
                        <div>
                            <label
                                for="contact-subject"
                                class="text-[10px] font-bold tracking-[0.2em] text-cream-dim uppercase"
                                >Subject *</label
                            >
                            <select
                                id="contact-subject"
                                v-model="form.subject"
                                required
                                class="mt-2 w-full rounded-sm border border-cream/15 bg-ink-950/60 px-4 py-3 text-sm text-cream focus:border-flame focus:ring-1 focus:ring-flame focus:outline-none"
                            >
                                <option value="" disabled>Choose a subject</option>
                                <option
                                    v-for="subject in subjects"
                                    :key="subject"
                                    :value="subject"
                                    class="bg-ink-950"
                                >
                                    {{ subject }}
                                </option>
                            </select>
                            <InputError :message="form.errors.subject" class="mt-1.5" />
                        </div>
                    </div>

                    <div>
                        <label
                            for="contact-message"
                            class="text-[10px] font-bold tracking-[0.2em] text-cream-dim uppercase"
                            >Message *</label
                        >
                        <textarea
                            id="contact-message"
                            v-model="form.message"
                            rows="6"
                            required
                            placeholder="Give us the details — dates, venue, crowd, links…"
                            class="mt-2 w-full resize-none rounded-sm border border-cream/15 bg-ink-950/60 px-4 py-3 text-sm text-cream placeholder:text-cream-dim/40 focus:border-flame focus:ring-1 focus:ring-flame focus:outline-none"
                        />
                        <div class="mt-1.5 flex items-center justify-between">
                            <InputError :message="form.errors.message" />
                            <span
                                class="text-[10px] tabular-nums text-cream-dim/60"
                                >{{ form.message.length }}/3000</span
                            >
                        </div>
                    </div>

                    <div
                        class="flex flex-col gap-4 border-t border-cream/10 pt-6 sm:flex-row sm:items-center sm:justify-between"
                    >
                        <p class="text-[10px] tracking-[0.14em] text-cream-dim uppercase">
                            We reply to every message
                        </p>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="group inline-flex items-center justify-center gap-3 rounded-full bg-flame px-8 py-4 text-[11px] font-bold tracking-[0.2em] text-ink-950 uppercase transition-all hover:bg-cream disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            {{ form.processing ? 'Sending…' : 'Send message' }}
                            <Send
                                v-if="!form.processing"
                                class="size-4 transition-transform group-hover:translate-x-0.5"
                            />
                        </button>
                    </div>
                </form>
            </div>

            <aside class="space-y-4">
                <a
                    v-for="channel in channels"
                    :key="channel.label"
                    :href="channel.href"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="group flex items-start gap-4 rounded-sm border border-cream/10 bg-ink-900 p-5 transition-colors hover:border-flame/40"
                >
                    <span
                        class="flex size-10 shrink-0 items-center justify-center rounded-sm bg-flame/10 text-flame transition-colors group-hover:bg-flame group-hover:text-ink-950"
                    >
                        <component :is="channel.icon" class="size-4" />
                    </span>
                    <div>
                        <p
                            class="text-[9px] font-bold tracking-[0.22em] text-cream-dim uppercase"
                        >
                            {{ channel.label }}
                        </p>
                        <p class="mt-1 text-sm font-semibold text-cream">
                            {{ channel.value }}
                        </p>
                        <p class="mt-0.5 text-xs text-cream-dim">
                            {{ channel.note }}
                        </p>
                    </div>
                </a>

                <div class="rounded-sm border border-cream/10 bg-ink-850 p-5">
                    <p
                        class="text-[10px] font-bold tracking-[0.24em] text-flame uppercase"
                    >
                        Studio hours
                    </p>
                    <div class="mt-3 space-y-2 text-sm text-cream-dim">
                        <p class="flex items-center justify-between gap-4">
                            <span>Mon – Fri</span>
                            <span class="text-cream">09:00 – 19:00</span>
                        </p>
                        <p class="flex items-center justify-between gap-4">
                            <span>Saturday</span>
                            <span class="text-cream">10:00 – 16:00</span>
                        </p>
                        <p class="flex items-center justify-between gap-4">
                            <span>Show days</span>
                            <span class="text-flame">On site</span>
                        </p>
                    </div>
                    <p
                        class="mt-3 flex items-center gap-2 border-t border-cream/10 pt-3 text-[10px] tracking-[0.14em] text-cream-dim uppercase"
                    >
                        <Clock class="size-3.5 text-flame" />
                        All times EAT (GMT+3)
                    </p>
                </div>

                <div class="rounded-sm border border-cream/10 bg-ink-900 p-5">
                    <p
                        class="text-[10px] font-bold tracking-[0.24em] text-flame uppercase"
                    >
                        Follow the movement
                    </p>
                    <p class="mt-2 text-xs leading-relaxed text-cream-dim">
                        New mixes, dates and behind-the-scenes clips drop first
                        on socials.
                    </p>
                    <div class="mt-4">
                        <SocialLinks />
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <section class="border-t border-cream/10">
        <div class="mx-auto max-w-7xl px-5 py-14 sm:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[10px] font-bold tracking-[0.3em] text-flame uppercase">
                        Find the studio
                    </p>
                    <h2
                        class="mt-2 font-display text-2xl tracking-wide text-cream uppercase sm:text-3xl"
                    >
                        Westlands, Nairobi
                    </h2>
                </div>
                <a
                    href="https://www.google.com/maps/search/?api=1&query=Westlands%2C+Nairobi"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-2 text-[10px] font-bold tracking-[0.2em] text-flame uppercase hover:text-cream"
                >
                    Open in maps
                    <ArrowRight class="size-3.5" />
                </a>
            </div>

            <div
                class="mt-6 overflow-hidden rounded-sm border border-cream/10 bg-ink-850 grayscale-[0.6] contrast-[1.05]"
            >
                <iframe
                    title="DJ Patiz studio location in Westlands, Nairobi"
                    src="https://www.openstreetmap.org/export/embed.html?bbox=36.7825%2C-1.2810%2C36.8240%2C-1.2470&layer=mapnik&marker=-1.2640%2C36.8030"
                    class="h-[22rem] w-full border-0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                />
            </div>
        </div>
    </section>
</template>
