<script setup lang="ts">
import { Quote, Star } from '@lucide/vue';
import type { Testimonial } from '@/types/models';

defineProps<{
    testimonial: Testimonial;
}>();
</script>

<template>
    <figure
        class="relative flex flex-col rounded-sm border border-cream/10 bg-ink-850 p-6 transition-colors hover:border-flame/30"
    >
        <Quote class="size-7 text-flame/50" />
        <div class="mt-4 flex gap-0.5">
            <Star
                v-for="star in testimonial.rating"
                :key="star"
                class="size-3.5 fill-flame text-flame"
            />
        </div>
        <blockquote
            class="mt-4 flex-1 text-sm leading-relaxed text-cream-dim italic"
        >
            “{{ testimonial.quote }}”
        </blockquote>
        <figcaption class="mt-6 border-t border-cream/10 pt-4">
            <p class="text-sm font-semibold text-cream">
                {{ testimonial.name }}
            </p>
            <p
                v-if="testimonial.role"
                class="mt-0.5 text-[10px] tracking-[0.18em] text-flame uppercase"
            >
                {{ testimonial.role }}
            </p>
        </figcaption>
    </figure>
</template>
