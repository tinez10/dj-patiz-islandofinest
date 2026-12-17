<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, Mail, ShieldCheck } from '@lucide/vue';
import PageHero from '@/components/public/PageHero.vue';

const updated = '14 December 2026';

const sections = [
    {
        title: 'Who we are',
        body: [
            'DJ Patiz (Islandoz Finest) is a Nairobi-based DJ, MC and entertainment brand. This website is operated by the Islandoz Finest team. When this policy says "we", "us" or "our", it refers to DJ Patiz and the Islandoz Finest team.',
            'You can reach us at bookings@djpatiz.com or 0705 407 130 for any question about this policy or your personal data.',
        ],
    },
    {
        title: 'What we collect',
        body: [
            'Booking enquiries: your name, email address, phone number, event type, event date, venue, city, expected guest count, budget and any message you choose to include.',
            'Contact messages: your name, email address, optional phone number, subject and message.',
            'Newsletter sign-ups: your email address and the date you subscribed.',
            'Merchandise orders are completed over WhatsApp. Payment and delivery details you share there are handled in that chat and are not stored on this website.',
            'Basic technical data such as your browser type and pages visited may be processed by our hosting provider to keep the site secure and working.',
        ],
    },
    {
        title: 'Why we use it',
        body: [
            'To respond to booking and contact enquiries and to prepare quotes.',
            'To manage confirmed bookings, logistics and event-day coordination.',
            'To send occasional updates about mixes, events and merchandise — only where you have asked to receive them.',
            'To keep the website secure, prevent spam and comply with legal obligations.',
        ],
    },
    {
        title: 'Legal basis',
        body: [
            'We process personal data in line with the Kenya Data Protection Act, 2019. Depending on the situation, we rely on your consent (for example, the newsletter), the steps needed to prepare or perform a booking, and our legitimate interest in running and securing the website.',
        ],
    },
    {
        title: 'Sharing',
        body: [
            'We do not sell your personal data. We only share it with service providers who help us operate — such as hosting, email delivery and messaging platforms — and only as far as needed to provide those services.',
            'We may disclose information where required by law, or to protect our rights, safety or property.',
        ],
    },
    {
        title: 'Retention',
        body: [
            'Booking and contact records are kept for as long as needed to manage the enquiry or event, and afterwards for a reasonable period for accounting and legal purposes.',
            'Newsletter data is kept until you unsubscribe. You can unsubscribe at any time by using the link in any mailing or by emailing us.',
        ],
    },
    {
        title: 'Cookies',
        body: [
            'This site uses only the cookies and local storage needed to keep you signed in to the admin area and to remember basic preferences. We do not run advertising trackers.',
            'You can clear cookies in your browser at any time. Some parts of the site, such as the admin area, will not work without them.',
        ],
    },
    {
        title: 'Your rights',
        body: [
            'Under the Data Protection Act you can ask to access, correct or delete the personal data we hold about you, object to certain processing, or withdraw consent you have given.',
            'To make a request, email bookings@djpatiz.com. We may need to verify your identity before acting. You also have the right to complain to the Office of the Data Protection Commissioner in Kenya.',
        ],
    },
    {
        title: 'Security',
        body: [
            'We use reasonable technical and organisational measures to protect the data you send us, including encrypted connections and restricted access to the admin area. No online transmission is completely secure, so please avoid sending sensitive information through the contact form.',
        ],
    },
    {
        title: 'Changes',
        body: [
            'We may update this policy from time to time. The date at the top of the page shows when it last changed. Material changes will be highlighted on this page.',
        ],
    },
];
</script>

<template>
    <Head title="Privacy Policy">
        <meta
            name="description"
            content="How DJ Patiz and the Islandoz Finest team collect, use and protect your personal data."
        />
    </Head>

    <PageHero
        eyebrow="Legal"
        title="Privacy policy"
        description="Plain-language answers about the information we collect, why we collect it and the control you have over it."
    >
        <template #actions>
            <p
                class="flex items-center gap-2 text-[10px] tracking-[0.2em] text-cream-dim uppercase"
            >
                <ShieldCheck class="size-4 text-flame" />
                Last updated {{ updated }}
            </p>
        </template>
    </PageHero>

    <section class="py-16 sm:py-24">
        <div class="mx-auto grid max-w-7xl gap-10 px-5 sm:px-8 lg:grid-cols-[0.32fr_1fr] lg:gap-16">
            <aside class="lg:sticky lg:top-28 lg:self-start">
                <div class="rounded-sm border border-cream/10 bg-ink-850 p-6">
                    <p class="text-[10px] font-bold tracking-[0.24em] text-flame uppercase">
                        On this page
                    </p>
                    <ul class="mt-4 space-y-2 text-sm text-cream-dim">
                        <li v-for="(section, index) in sections" :key="section.title">
                            <a
                                :href="`#section-${index + 1}`"
                                class="transition-colors hover:text-flame"
                            >
                                {{ String(index + 1).padStart(2, '0') }}.
                                {{ section.title }}
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="mt-4 rounded-sm border border-cream/10 bg-ink-900 p-6">
                    <Mail class="size-5 text-flame" />
                    <p class="mt-3 text-sm font-semibold text-cream">
                        Questions about your data?
                    </p>
                    <p class="mt-1 text-xs leading-relaxed text-cream-dim">
                        Email the team and we will respond within a reasonable
                        period.
                    </p>
                    <a
                        href="mailto:bookings@djpatiz.com"
                        class="mt-3 inline-flex items-center gap-2 text-[10px] font-bold tracking-[0.18em] text-flame uppercase hover:text-cream"
                    >
                        bookings@djpatiz.com
                        <ArrowRight class="size-3.5" />
                    </a>
                </div>
            </aside>

            <div class="space-y-10">
                <section
                    v-for="(section, index) in sections"
                    :id="`section-${index + 1}`"
                    :key="section.title"
                    class="scroll-mt-28 border-b border-cream/10 pb-10 last:border-b-0 last:pb-0"
                >
                    <div class="flex items-baseline gap-4">
                        <span
                            class="font-display text-2xl text-flame/70 tabular-nums"
                            >{{ String(index + 1).padStart(2, '0') }}</span
                        >
                        <h2
                            class="font-display text-2xl tracking-wide text-cream uppercase sm:text-3xl"
                        >
                            {{ section.title }}
                        </h2>
                    </div>
                    <div class="mt-4 space-y-4 pl-10">
                        <p
                            v-for="(paragraph, pIndex) in section.body"
                            :key="pIndex"
                            class="text-sm leading-relaxed text-cream-dim sm:text-base"
                        >
                            {{ paragraph }}
                        </p>
                    </div>
                </section>

                <div
                    class="flex flex-col items-start justify-between gap-4 rounded-sm border border-flame/25 bg-flame/5 p-6 sm:flex-row sm:items-center"
                >
                    <div>
                        <p class="font-display text-xl tracking-wide text-cream uppercase">
                            Need to book instead?
                        </p>
                        <p class="mt-1 text-sm text-cream-dim">
                            The booking form is the quickest way to check a date.
                        </p>
                    </div>
                    <Link
                        href="/booking"
                        class="inline-flex shrink-0 items-center gap-2 rounded-full bg-flame px-6 py-3 text-[10px] font-bold tracking-[0.2em] text-ink-950 uppercase transition-colors hover:bg-cream"
                    >
                        Book the DJ
                        <ArrowRight class="size-3.5" />
                    </Link>
                </div>
            </div>
        </div>
    </section>
</template>
