<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowUpRight } from '@lucide/vue';
import { formatPrice } from '@/lib/format';
import type { Product } from '@/types/models';

defineProps<{
    product: Product;
}>();
</script>

<template>
    <Link
        :href="`/merchandise/${product.slug}`"
        class="group flex flex-col overflow-hidden rounded-sm border border-cream/10 bg-ink-850 transition-all duration-500 hover:border-flame/40"
    >
        <div class="relative aspect-[4/5] overflow-hidden bg-ink-800">
            <img
                v-if="product.image"
                :src="product.image"
                :alt="product.name"
                loading="lazy"
                class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
            />
            <div
                v-else
                class="flex h-full w-full items-center justify-center bg-gradient-to-br from-ink-800 to-ink-950"
            >
                <span class="font-display text-4xl text-cream/20 uppercase"
                    >IF</span
                >
            </div>
            <div
                class="absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-ink-950/80 to-transparent"
            />
            <span
                class="absolute top-3 left-3 rounded-full bg-cream/95 px-3 py-1 text-[9px] font-bold tracking-[0.18em] text-ink-950 uppercase"
                >{{ product.category }}</span
            >
            <span
                v-if="!product.in_stock"
                class="absolute top-3 right-3 rounded-full bg-ink-950/80 px-3 py-1 text-[9px] font-bold tracking-[0.18em] text-cream uppercase"
                >Sold out</span
            >
            <span
                class="absolute right-3 bottom-3 flex size-9 items-center justify-center rounded-full bg-flame text-ink-950 opacity-0 transition-all duration-500 group-hover:opacity-100"
            >
                <ArrowUpRight class="size-4" />
            </span>
        </div>
        <div class="flex flex-1 flex-col p-4">
            <h3
                class="font-display text-lg leading-tight tracking-wide text-cream uppercase transition-colors group-hover:text-flame"
            >
                {{ product.name }}
            </h3>
            <p class="mt-1 text-[11px] tracking-[0.16em] text-cream-dim uppercase">
                {{ product.sizes ? product.sizes.join(' · ') : 'One size' }}
            </p>
            <p class="mt-3 text-sm font-semibold text-flame">
                {{ formatPrice(product.price) }}
            </p>
        </div>
    </Link>
</template>
