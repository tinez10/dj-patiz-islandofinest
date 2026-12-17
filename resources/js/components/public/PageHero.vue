<script setup lang="ts">
withDefaults(
    defineProps<{
        eyebrow?: string;
        title: string;
        description?: string;
    }>(),
    {
        eyebrow: undefined,
        description: undefined,
    },
);
</script>

<template>
    <section class="relative overflow-hidden bg-ink-950 pt-36 pb-16 sm:pt-44 sm:pb-20">
        <div class="absolute inset-0 bg-grid opacity-50" />
        <div
            class="absolute -top-32 left-1/2 h-80 w-[42rem] -translate-x-1/2 rounded-full bg-flame/15 blur-[120px]"
        />
        <div
            v-for="n in 3"
            :key="n"
            class="absolute hidden rounded-full border border-cream/5 lg:block"
            :style="{
                width: `${n * 220}px`,
                height: `${n * 220}px`,
                left: '58%',
                top: `${n * -60}px`,
            }"
        />
        <div class="relative mx-auto max-w-7xl px-5 sm:px-8">
            <p
                v-if="eyebrow"
                class="flex items-center gap-3 text-[11px] font-medium tracking-[0.35em] text-flame uppercase"
            >
                <span class="h-px w-8 bg-flame/70" />
                {{ eyebrow }}
            </p>
            <h1
                class="mt-5 max-w-4xl font-display text-[clamp(2.8rem,8vw,6rem)] leading-[0.92] tracking-wide text-cream uppercase"
            >
                {{ title }}
            </h1>
            <p
                v-if="description"
                class="mt-6 max-w-2xl text-sm leading-relaxed text-cream-dim sm:text-base"
            >
                {{ description }}
            </p>
            <div v-if="$slots.actions" class="mt-9">
                <slot name="actions" />
            </div>
        </div>
    </section>
</template>
