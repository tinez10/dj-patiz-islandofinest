<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, Check, ChevronDown, Sparkles } from '@lucide/vue';
import { ref } from 'vue';
import PageHero from '@/components/public/PageHero.vue';
import SectionHeading from '@/components/public/SectionHeading.vue';
import ServiceIcon from '@/components/public/ServiceIcon.vue';
import TestimonialCard from '@/components/public/TestimonialCard.vue';
import { formatPrice } from '@/lib/format';
import type { Service, Testimonial } from '@/types/models';

defineProps<{
    services: Service[];
    testimonials: Testimonial[];
}>();

const openFaq = ref<number | null>(0);

const faqs = [
    {
        question: 'How far in advance should I book?',
        answer: 'For weddings and large corporate events, 2–4 months is ideal. Club nights and smaller private parties can often be locked in 3–6 weeks ahead, subject to the calendar. Peak December dates usually go first.',
    },
    {
        question: 'Do you travel outside Nairobi?',
        answer: 'Yes. DJ Patiz regularly plays across Kenya and has performed in Kampala, Dar es Salaam and Dubai. Travel, accommodation and a local transport allowance are added to the quote for out-of-town events.',
    },
    {
        question: 'Can you provide sound and lighting?',
        answer: 'Absolutely. Full production is available — line array sound, wireless mics, intelligent lighting and an on-site engineer. If your venue already has a system, we can work with it after a quick technical check.',
    },
    {
        question: 'What kind of music do you play?',
        answer: 'The core is roots reggae, dancehall, dub, lovers rock, ska and old-school riddims, with open-format flexibility for weddings and corporate crowds. Every booking starts with a conversation about the room and the audience.',
    },
    {
        question: 'Can you MC our event too?',
        answer: 'Yes. MC and hosting can be added to any DJ booking, or booked on its own. Patiz hosts in English and Swahili and can script the full programme with your planner.',
    },
    {
        question: 'How do payments work?',
        answer: 'A 50% deposit confirms the date, with the balance due 7 days before the event. Invoices, receipts and payment plans are available. Dates are only held once the deposit is received.',
    },
];

const steps = [
    {
        number: '01',
        title: 'Tell us the vision',
        text: 'Share the date, venue, crowd and the feeling you want in the room. We reply within 24 hours with availability and a tailored quote.',
    },
    {
        number: '02',
        title: 'Build the plan',
        text: 'We lock the timeline, technical needs and music direction. For weddings and corporate events we coordinate directly with your planner.',
    },
    {
        number: '03',
        title: 'Showtime',
        text: 'Patiz arrives early, sound-checks, and takes the room on a ride. You handle the memories — the music is handled.',
    },
];
</script>

<template>
    <Head title="DJ Services">
        <meta
            name="description"
            content="DJ Patiz offers club sets, wedding DJs, corporate entertainment, MC hosting, sound and lighting production across Kenya."
        />
    </Head>

    <PageHero
        eyebrow="DJ services"
        title="The full entertainment package"
        description="Club nights, weddings, corporate activations and private parties — with DJ, MC, sound and lighting handled by one trusted team."
    >
        <template #actions>
            <div class="flex flex-wrap gap-3">
                <Link
                    href="/booking"
                    class="group inline-flex items-center gap-3 rounded-full bg-flame px-7 py-4 text-[11px] font-bold tracking-[0.2em] text-ink-950 uppercase transition-all hover:bg-cream"
                >
                    Request a quote
                    <ArrowRight class="size-4" />
                </Link>
                <a
                    href="tel:0705407130"
                    class="inline-flex items-center gap-3 rounded-full border border-cream/25 px-7 py-4 text-[11px] font-bold tracking-[0.2em] text-cream uppercase transition-all hover:border-flame hover:text-flame"
                >
                    Call the team
                </a>
            </div>
        </template>
    </PageHero>

    <section class="py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <SectionHeading
                eyebrow="What we offer"
                title="Built for every kind of room"
                description="Each service is quoted around your date, venue and technical needs. Transparent starting prices, no surprises."
            />

            <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                <article
                    v-for="service in services"
                    :key="service.id"
                    class="group flex flex-col rounded-sm border border-cream/10 bg-ink-850 p-7 transition-all duration-500 hover:border-flame/40 hover:bg-ink-800"
                    v-reveal
                >
                    <div class="flex items-start justify-between">
                        <span
                            class="flex size-12 items-center justify-center rounded-sm bg-flame/10 text-flame transition-colors group-hover:bg-flame group-hover:text-ink-950"
                        >
                            <ServiceIcon :icon="service.icon" class="size-6" />
                        </span>
                        <span
                            class="rounded-full border border-cream/15 px-3 py-1 text-[9px] font-semibold tracking-[0.16em] text-cream-dim uppercase"
                            >From {{ formatPrice(service.starting_price) }}</span
                        >
                    </div>
                    <h3
                        class="mt-6 font-display text-xl tracking-wide text-cream uppercase"
                    >
                        {{ service.title }}
                    </h3>
                    <p class="mt-3 text-sm leading-relaxed text-cream-dim">
                        {{ service.description }}
                    </p>
                    <ul
                        v-if="service.features"
                        class="mt-5 flex-1 space-y-2 border-t border-cream/10 pt-5"
                    >
                        <li
                            v-for="feature in service.features"
                            :key="feature"
                            class="flex items-start gap-2.5 text-sm text-cream-dim"
                        >
                            <Check class="mt-0.5 size-4 shrink-0 text-flame" />
                            {{ feature }}
                        </li>
                    </ul>
                    <Link
                        href="/booking"
                        class="mt-6 inline-flex items-center gap-2 text-[10px] font-bold tracking-[0.2em] text-flame uppercase transition-colors hover:text-cream"
                    >
                        Enquire about this
                        <ArrowRight class="size-3.5" />
                    </Link>
                </article>
            </div>
        </div>
    </section>

    <section class="border-y border-cream/10 bg-ink-900 py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <SectionHeading
                eyebrow="How it works"
                title="Three steps to showtime"
                align="center"
            />
            <div class="mt-14 grid gap-8 md:grid-cols-3">
                <div
                    v-for="(step, index) in steps"
                    :key="step.number"
                    class="relative"
                >
                    <div class="flex items-center gap-4">
                        <span
                            class="flex size-14 items-center justify-center rounded-full border border-flame/40 font-display text-xl text-flame"
                            >{{ step.number }}</span
                        >
                        <span
                            v-if="index < steps.length - 1"
                            class="hidden h-px flex-1 bg-cream/10 md:block"
                        />
                    </div>
                    <h3
                        class="mt-6 font-display text-xl tracking-wide text-cream uppercase"
                    >
                        {{ step.title }}
                    </h3>
                    <p class="mt-3 text-sm leading-relaxed text-cream-dim">
                        {{ step.text }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 sm:py-28">
        <div
            class="mx-auto grid max-w-7xl gap-12 px-5 sm:px-8 lg:grid-cols-[0.85fr_1.15fr]"
        >
            <div>
                <SectionHeading
                    eyebrow="Questions"
                    title="Good to know"
                    description="Everything we get asked before a booking. Still unsure? Send a message — we're quick to reply."
                />
                <div
                    class="mt-8 rounded-sm border border-cream/10 bg-ink-850 p-6"
                >
                    <Sparkles class="size-6 text-flame" />
                    <p class="mt-3 text-sm leading-relaxed text-cream-dim">
                        Not sure which package fits? Tell us the date and guest
                        count and we'll recommend the right setup — no
                        obligation.
                    </p>
                    <Link
                        href="/contact"
                        class="mt-4 inline-flex items-center gap-2 text-[10px] font-bold tracking-[0.2em] text-flame uppercase hover:text-cream"
                    >
                        Ask a question
                        <ArrowRight class="size-3.5" />
                    </Link>
                </div>
            </div>

            <div class="divide-y divide-cream/10 border-y border-cream/10">
                <div v-for="(faq, index) in faqs" :key="faq.question">
                    <button
                        type="button"
                        class="flex w-full items-center justify-between gap-6 py-5 text-left"
                        :aria-expanded="openFaq === index"
                        @click="openFaq = openFaq === index ? null : index"
                    >
                        <span
                            class="text-sm font-semibold text-cream sm:text-base"
                            >{{ faq.question }}</span
                        >
                        <ChevronDown
                            class="size-5 shrink-0 text-flame transition-transform duration-300"
                            :class="openFaq === index ? 'rotate-180' : ''"
                        />
                    </button>
                    <div
                        class="grid transition-all duration-300 ease-out"
                        :class="
                            openFaq === index
                                ? 'grid-rows-[1fr] pb-5 opacity-100'
                                : 'grid-rows-[0fr] opacity-0'
                        "
                    >
                        <div class="overflow-hidden">
                            <p class="max-w-2xl text-sm leading-relaxed text-cream-dim">
                                {{ faq.answer }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section
        v-if="testimonials.length"
        class="border-y border-cream/10 bg-ink-900 py-20"
    >
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div class="grid gap-5 md:grid-cols-2">
                <TestimonialCard
                    v-for="testimonial in testimonials"
                    :key="testimonial.id"
                    :testimonial="testimonial"
                />
            </div>
        </div>
    </section>

    <section class="py-16">
        <div
            class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-6 px-5 text-center sm:flex-row sm:px-8 sm:text-left"
        >
            <div>
                <p class="font-display text-3xl leading-tight text-cream uppercase">
                    Let's lock your date.
                </p>
                <p class="mt-2 text-sm text-cream-dim">
                    Deposits secure the calendar. Availability moves fast in
                    December.
                </p>
            </div>
            <Link
                href="/booking"
                class="group inline-flex shrink-0 items-center gap-3 rounded-full bg-flame px-7 py-4 text-[11px] font-bold tracking-[0.2em] text-ink-950 uppercase transition-all hover:bg-cream"
            >
                Book the DJ
                <ArrowRight
                    class="size-4 transition-transform group-hover:translate-x-1"
                />
            </Link>
        </div>
    </section>
</template>
