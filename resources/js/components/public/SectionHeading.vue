<script setup lang="ts">
withDefaults(
    defineProps<{
        eyebrow?: string;
        title: string;
        description?: string;
        align?: 'left' | 'center';
    }>(),
    {
        eyebrow: undefined,
        description: undefined,
        align: 'left',
    },
);
</script>

<template>
    <div
        class="flex flex-col gap-4"
        :class="align === 'center' ? 'items-center text-center' : 'items-start'"
    >
        <p
            v-if="eyebrow"
            class="flex items-center gap-3 text-[11px] font-medium tracking-[0.35em] text-flame uppercase"
        >
            <span class="h-px w-8 bg-flame/70" />
            {{ eyebrow }}
        </p>
        <h2
            class="font-display text-[clamp(2rem,5vw,3.6rem)] leading-[0.95] tracking-wide text-cream uppercase"
        >
            {{ title }}
        </h2>
        <p
            v-if="description"
            class="max-w-2xl text-sm leading-relaxed text-cream-dim sm:text-base"
        >
            {{ description }}
        </p>
        <slot />
    </div>
</template>
