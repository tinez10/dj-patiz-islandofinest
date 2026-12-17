<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowUpRight, Mail, MapPin, Phone, Send } from '@lucide/vue';
import InputError from '@/components/InputError.vue';
import SocialLinks from '@/components/public/SocialLinks.vue';

const year = new Date().getFullYear();

const form = useForm({ email: '' });

function subscribe(): void {
    form.post('/newsletter', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
}

const exploreLinks = [
    { label: 'About DJ Patiz', href: '/about' },
    { label: 'Upcoming Events', href: '/events' },
    { label: 'Audio Mixes', href: '/mixes' },
    { label: 'Video Mixes', href: '/videos' },
    { label: 'Gallery', href: '/gallery' },
    { label: 'Book the DJ', href: '/booking' },
];

const serviceLinks = [
    { label: 'Club & Nightlife', href: '/services' },
    { label: 'Weddings', href: '/services' },
    { label: 'Corporate Events', href: '/services' },
    { label: 'Sound & Lighting', href: '/services' },
    { label: 'Merchandise', href: '/merchandise' },
    { label: 'Contact', href: '/contact' },
];
</script>

<template>
    <footer class="relative overflow-hidden bg-ink-950">
        <div class="absolute inset-0 bg-grid opacity-30" />
        <div
            class="absolute -bottom-40 left-1/2 h-96 w-[70rem] -translate-x-1/2 rounded-full bg-flame/10 blur-[130px]"
        />

        <div class="relative h-[3px] bg-reggae-stripe" />

        <div class="relative border-t border-cream/10">
            <div
                class="mx-auto grid max-w-7xl gap-12 px-5 py-16 sm:px-8 lg:grid-cols-[1.4fr_1fr_1fr_1.4fr] lg:py-20"
            >
                <div>
                    <Link href="/" class="flex items-center gap-3">
                        <span
                            class="flex size-11 items-center justify-center rounded-sm bg-flame text-ink-950"
                        >
                            <span class="font-display text-2xl leading-none"
                                >P</span
                            >
                        </span>
                        <span class="leading-none">
                            <span
                                class="block font-display text-2xl tracking-[0.08em] text-cream uppercase"
                                >DJ Patiz</span
                            >
                            <span
                                class="mt-1 block text-[9px] font-semibold tracking-[0.42em] text-flame uppercase"
                                >Islandoz Finest</span
                            >
                        </span>
                    </Link>
                    <p class="mt-6 max-w-xs text-sm leading-relaxed text-cream-dim">
                        Nairobi-based Reggae DJ and selector moving crowds
                        across roots reggae, dancehall, dub and lovers rock.
                        From club floors to wedding stages — the music is the
                        mission.
                    </p>
                    <div class="mt-6">
                        <SocialLinks />
                    </div>
                </div>

                <div>
                    <h3
                        class="text-[11px] font-semibold tracking-[0.3em] text-cream uppercase"
                    >
                        Explore
                    </h3>
                    <ul class="mt-5 space-y-3">
                        <li v-for="link in exploreLinks" :key="link.label">
                            <Link
                                :href="link.href"
                                class="group flex items-center gap-2 text-sm text-cream-dim transition-colors hover:text-flame"
                            >
                                <span
                                    class="h-px w-0 bg-flame transition-all group-hover:w-3"
                                />
                                {{ link.label }}
                            </Link>
                        </li>
                    </ul>
                </div>

                <div>
                    <h3
                        class="text-[11px] font-semibold tracking-[0.3em] text-cream uppercase"
                    >
                        Services
                    </h3>
                    <ul class="mt-5 space-y-3">
                        <li v-for="link in serviceLinks" :key="link.label">
                            <Link
                                :href="link.href"
                                class="group flex items-center gap-2 text-sm text-cream-dim transition-colors hover:text-flame"
                            >
                                <span
                                    class="h-px w-0 bg-flame transition-all group-hover:w-3"
                                />
                                {{ link.label }}
                            </Link>
                        </li>
                    </ul>
                </div>

                <div>
                    <h3
                        class="text-[11px] font-semibold tracking-[0.3em] text-cream uppercase"
                    >
                        Get in touch
                    </h3>
                    <ul class="mt-5 space-y-4 text-sm text-cream-dim">
                        <li class="flex items-start gap-3">
                            <MapPin class="mt-0.5 size-4 shrink-0 text-flame" />
                            <span>Westlands, Nairobi<br />Kenya</span>
                        </li>
                        <li>
                            <a
                                href="tel:0705407130"
                                class="flex items-center gap-3 transition-colors hover:text-flame"
                            >
                                <Phone class="size-4 shrink-0 text-flame" />
                                0705 407 130
                            </a>
                        </li>
                        <li>
                            <a
                                href="mailto:bookings@djpatiz.com"
                                class="flex items-center gap-3 transition-colors hover:text-flame"
                            >
                                <Mail class="size-4 shrink-0 text-flame" />
                                bookings@djpatiz.com
                            </a>
                        </li>
                    </ul>

                    <form class="mt-6" @submit.prevent="subscribe">
                        <label
                            for="newsletter-email"
                            class="text-[10px] font-semibold tracking-[0.25em] text-cream-dim uppercase"
                            >Join the mailing list</label
                        >
                        <div
                            class="mt-2 flex items-center gap-2 rounded-full border border-cream/15 bg-cream/5 p-1 pl-4 transition-colors focus-within:border-flame/60"
                        >
                            <input
                                id="newsletter-email"
                                v-model="form.email"
                                type="email"
                                required
                                placeholder="your@email.com"
                                class="min-w-0 flex-1 bg-transparent text-sm text-cream placeholder:text-cream-dim/50 focus:outline-none"
                            />
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="flex size-9 shrink-0 items-center justify-center rounded-full bg-flame text-ink-950 transition-colors hover:bg-cream disabled:opacity-50"
                                aria-label="Subscribe"
                            >
                                <Send class="size-4" />
                            </button>
                        </div>
                        <InputError
                            :message="form.errors.email"
                            class="mt-2"
                        />
                    </form>
                </div>
            </div>
        </div>

        <div class="relative border-t border-cream/10">
            <div
                class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-5 py-6 text-[11px] tracking-[0.14em] text-cream-dim uppercase sm:flex-row sm:px-8"
            >
                <p>© {{ year }} DJ Patiz · Islandoz Finest. All rights reserved.</p>
                <div class="flex items-center gap-6">
                    <Link
                        href="/privacy"
                        class="transition-colors hover:text-flame"
                        >Privacy Policy</Link
                    >
                    <a
                        href="https://www.instagram.com/"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex items-center gap-1 transition-colors hover:text-flame"
                    >
                        Built for the culture
                        <ArrowUpRight class="size-3" />
                    </a>
                </div>
            </div>
        </div>

        <div
            class="pointer-events-none relative -mb-4 overflow-hidden px-5 sm:-mb-8 sm:px-8"
            aria-hidden="true"
        >
            <p
                class="text-outline mx-auto max-w-7xl text-center font-display text-[clamp(4rem,18vw,16rem)] leading-[0.78] tracking-wide whitespace-nowrap uppercase opacity-40 select-none"
            >
                DJ Patiz
            </p>
        </div>
    </footer>
</template>
