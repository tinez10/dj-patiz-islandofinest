<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { Menu, Phone, X } from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import SocialLinks from '@/components/public/SocialLinks.vue';

const page = usePage();
const open = ref(false);
const scrolled = ref(false);

const navItems = [
    { label: 'Home', href: '/' },
    { label: 'About', href: '/about' },
    { label: 'Events', href: '/events' },
    { label: 'Mixes', href: '/mixes' },
    { label: 'Videos', href: '/videos' },
    { label: 'Gallery', href: '/gallery' },
    { label: 'Merch', href: '/merchandise' },
    { label: 'Services', href: '/services' },
    { label: 'Contact', href: '/contact' },
];

const currentUrl = computed(() => page.url.split('?')[0] ?? '/');

function isActive(href: string): boolean {
    if (href === '/') {
        return currentUrl.value === '/';
    }

    return currentUrl.value.startsWith(href);
}

function onScroll(): void {
    scrolled.value = window.scrollY > 24;
}

onMounted(() => {
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
});

onBeforeUnmount(() => {
    window.removeEventListener('scroll', onScroll);
    document.body.style.overflow = '';
});

watch(open, (value) => {
    document.body.style.overflow = value ? 'hidden' : '';
});

watch(currentUrl, () => {
    open.value = false;
});
</script>

<template>
    <header class="fixed inset-x-0 top-0 z-50">
        <div class="h-[3px] bg-reggae-stripe" />
        <div
            class="hidden border-b border-cream/5 bg-ink-950/95 lg:block"
        >
            <div
                class="mx-auto flex max-w-7xl items-center justify-between px-8 py-2.5 text-[10px] font-medium tracking-[0.28em] text-cream-dim uppercase"
            >
                <div class="flex items-center gap-7">
                    <span class="flex items-center gap-2">
                        <span class="size-1.5 rounded-full bg-flame" />
                        Nairobi · Kenya
                    </span>
                    <span class="hidden xl:inline"
                        >Available for 2027 bookings</span
                    >
                </div>
                <div class="flex items-center gap-6">
                    <a
                        href="tel:0705407130"
                        class="flex items-center gap-2 transition-colors hover:text-flame"
                    >
                        <Phone class="size-3" />
                        0705 407 130
                    </a>
                    <SocialLinks size="sm" />
                </div>
            </div>
        </div>

        <div
            class="transition-all duration-300"
            :class="
                scrolled || open
                    ? 'border-b border-cream/10 bg-ink-950/90 backdrop-blur-xl'
                    : 'bg-gradient-to-b from-ink-950/80 to-transparent'
            "
        >
            <div
                class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-5 py-4 sm:px-8"
            >
                <Link href="/" class="group flex items-center gap-3">
                    <span
                        class="relative flex size-11 items-center justify-center overflow-hidden rounded-sm bg-flame text-ink-950 shadow-[0_0_30px_-8px_rgba(21,159,75,0.8)]"
                    >
                        <span
                            class="font-display text-2xl leading-none tracking-tight"
                            >P</span
                        >
                        <span
                            class="absolute inset-0 bg-gradient-to-tr from-transparent via-white/25 to-transparent opacity-0 transition-opacity group-hover:opacity-100"
                        />
                    </span>
                    <span class="leading-none">
                        <span
                            class="block font-display text-xl tracking-[0.08em] text-cream uppercase sm:text-2xl"
                            >DJ Patiz</span
                        >
                        <span
                            class="mt-1 block text-[8px] font-semibold tracking-[0.42em] text-flame uppercase sm:text-[9px]"
                            >Islandoz Finest</span
                        >
                    </span>
                </Link>

                <nav class="hidden items-center gap-6 xl:flex">
                    <Link
                        v-for="item in navItems"
                        :key="item.href"
                        :href="item.href"
                        class="relative py-2 text-[11px] font-semibold tracking-[0.18em] uppercase transition-colors"
                        :class="
                            isActive(item.href)
                                ? 'text-flame'
                                : 'text-cream-dim hover:text-cream'
                        "
                    >
                        {{ item.label }}
                        <span
                            v-if="isActive(item.href)"
                            class="absolute inset-x-0 -bottom-0.5 h-px bg-flame"
                        />
                    </Link>
                </nav>

                <div class="flex items-center gap-3">
                    <Link
                        href="/booking"
                        class="group hidden items-center gap-2 rounded-full bg-flame px-6 py-3 text-[11px] font-bold tracking-[0.18em] text-ink-950 uppercase transition-all hover:bg-cream sm:inline-flex"
                    >
                        Book the DJ
                        <span
                            class="transition-transform group-hover:translate-x-1"
                            >→</span
                        >
                    </Link>
                    <button
                        type="button"
                        class="flex size-11 items-center justify-center rounded-full border border-cream/15 text-cream transition-colors hover:border-flame hover:text-flame xl:hidden"
                        aria-label="Open menu"
                        @click="open = true"
                    >
                        <Menu class="size-5" />
                    </button>
                </div>
            </div>
        </div>

        <Transition
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="open"
                class="fixed inset-0 z-[60] flex flex-col overflow-y-auto bg-ink-950 xl:hidden"
            >
                <div class="absolute inset-0 bg-grid opacity-40" />
                <div
                    class="absolute -top-24 right-0 h-72 w-72 rounded-full bg-flame/20 blur-[100px]"
                />
                <div
                    class="relative flex items-center justify-between px-5 py-4 sm:px-8"
                >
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
                                class="block font-display text-xl tracking-[0.08em] text-cream uppercase"
                                >DJ Patiz</span
                            >
                            <span
                                class="mt-1 block text-[8px] font-semibold tracking-[0.42em] text-flame uppercase"
                                >Islandoz Finest</span
                            >
                        </span>
                    </Link>
                    <button
                        type="button"
                        class="flex size-11 items-center justify-center rounded-full border border-cream/15 text-cream"
                        aria-label="Close menu"
                        @click="open = false"
                    >
                        <X class="size-5" />
                    </button>
                </div>

                <nav
                    class="relative flex flex-1 flex-col justify-center gap-1 px-5 py-8 sm:px-8"
                >
                    <Link
                        v-for="(item, index) in navItems"
                        :key="item.href"
                        :href="item.href"
                        class="group flex items-baseline justify-between border-b border-cream/5 py-3 font-display text-3xl tracking-wide uppercase transition-colors sm:text-4xl"
                        :class="
                            isActive(item.href)
                                ? 'text-flame'
                                : 'text-cream hover:text-flame'
                        "
                    >
                        <span class="flex items-baseline gap-4">
                            <span
                                class="font-sans text-[10px] font-semibold tracking-[0.2em] text-cream-dim/60"
                                >0{{ index + 1 }}</span
                            >
                            {{ item.label }}
                        </span>
                        <span
                            class="text-lg text-flame opacity-0 transition-opacity group-hover:opacity-100"
                            >↗</span
                        >
                    </Link>
                </nav>

                <div
                    class="relative flex flex-col gap-5 border-t border-cream/10 px-5 py-6 sm:px-8"
                >
                    <Link
                        href="/booking"
                        class="flex items-center justify-center gap-2 rounded-full bg-flame px-6 py-4 text-xs font-bold tracking-[0.2em] text-ink-950 uppercase"
                        @click="open = false"
                    >
                        Book the DJ
                    </Link>
                    <div class="flex items-center justify-between">
                        <SocialLinks />
                        <a
                            href="tel:0705407130"
                            class="text-[11px] tracking-[0.2em] text-cream-dim uppercase"
                            >0705 407 130</a
                        >
                    </div>
                </div>
            </div>
        </Transition>
    </header>
</template>
