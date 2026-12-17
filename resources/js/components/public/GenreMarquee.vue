<script setup lang="ts">
const items = [
    'Roots Reggae',
    'Dancehall',
    'Dub',
    'Lovers Rock',
    'Ska',
    'Old School',
    'Riddims',
    'Reggae Soul',
];
</script>

<template>
    <div
        class="relative flex overflow-hidden border-y border-cream/10 bg-flame py-4 text-ink-950"
    >
        <div class="animate-marquee flex min-w-max items-center">
            <template v-for="copy in 2" :key="copy">
                <div
                    v-for="item in items"
                    :key="`${copy}-${item}`"
                    class="flex items-center gap-8 px-8"
                >
                    <span
                        class="font-display text-lg tracking-[0.18em] whitespace-nowrap uppercase sm:text-xl"
                        >{{ item }}</span
                    >
                    <span class="text-base">✦</span>
                </div>
            </template>
        </div>
    </div>
</template>
