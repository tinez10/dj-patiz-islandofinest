<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, MessageCircle, Package, ShoppingBag } from '@lucide/vue';
import { computed, ref } from 'vue';
import PageHero from '@/components/public/PageHero.vue';
import ProductCard from '@/components/public/ProductCard.vue';
import type { Product } from '@/types/models';

const props = defineProps<{
    products: Product[];
    categories: string[];
}>();

const category = ref<string>('all');

const filtered = computed(() =>
    category.value === 'all'
        ? props.products
        : props.products.filter((product) => product.category === category.value),
);

const inStock = computed(
    () => props.products.filter((product) => product.in_stock).length,
);
</script>

<template>
    <Head title="Merchandise">
        <meta
            name="description"
            content="Shop DJ Patiz × Islandoz Finest merchandise — heavyweight tees, hoodies, snapbacks and totes. Order directly via WhatsApp."
        />
    </Head>

    <PageHero
        eyebrow="Islandoz Finest merch"
        title="Wear the sound"
        description="Limited runs of heavyweight apparel and everyday accessories, printed and embroidered in Nairobi. When it's gone, it's gone."
    >
        <template #actions>
            <div
                class="flex flex-wrap items-center gap-5 text-[10px] tracking-[0.18em] text-cream-dim uppercase"
            >
                <span class="flex items-center gap-2">
                    <Package class="size-4 text-flame" />
                    {{ inStock }} pieces in stock
                </span>
                <span class="flex items-center gap-2">
                    <MessageCircle class="size-4 text-flame" />
                    Order via WhatsApp
                </span>
            </div>
        </template>
    </PageHero>

    <section class="py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div
                class="flex flex-col gap-5 border-b border-cream/10 pb-8 sm:flex-row sm:items-center sm:justify-between"
            >
                <div class="flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        class="rounded-full px-4 py-2 text-[10px] font-bold tracking-[0.16em] uppercase transition-colors"
                        :class="
                            category === 'all'
                                ? 'bg-flame text-ink-950'
                                : 'border border-cream/15 text-cream-dim hover:border-flame/50 hover:text-cream'
                        "
                        @click="category = 'all'"
                    >
                        All pieces
                    </button>
                    <button
                        v-for="item in categories"
                        :key="item"
                        type="button"
                        class="rounded-full px-4 py-2 text-[10px] font-bold tracking-[0.16em] uppercase transition-colors"
                        :class="
                            category === item
                                ? 'bg-flame text-ink-950'
                                : 'border border-cream/15 text-cream-dim hover:border-flame/50 hover:text-cream'
                        "
                        @click="category = item"
                    >
                        {{ item }}
                    </button>
                </div>

                <p class="text-[10px] tracking-[0.2em] text-cream-dim uppercase">
                    {{ filtered.length }}
                    {{ filtered.length === 1 ? 'piece' : 'pieces' }} · Nairobi
                    delivery
                </p>
            </div>

            <div
                v-if="filtered.length"
                class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4"
            >
                <ProductCard
                    v-for="product in filtered"
                    :key="product.id"
                    :product="product"
                    v-reveal
                />
            </div>

            <div
                v-else
                class="mt-8 flex flex-col items-center rounded-sm border border-dashed border-cream/15 bg-ink-850 px-6 py-20 text-center"
            >
                <ShoppingBag class="size-9 text-flame" />
                <p class="mt-4 font-display text-2xl text-cream uppercase">
                    Nothing in this drop
                </p>
                <p class="mt-2 text-sm text-cream-dim">
                    This category is between drops. Check the rest of the shop.
                </p>
                <button
                    type="button"
                    class="mt-5 rounded-full bg-flame px-6 py-3 text-[10px] font-bold tracking-[0.2em] text-ink-950 uppercase"
                    @click="category = 'all'"
                >
                    View all merch
                </button>
            </div>

            <div
                class="mt-12 grid gap-5 rounded-sm border border-cream/10 bg-ink-850 p-6 sm:grid-cols-3 sm:p-8"
            >
                <div>
                    <p
                        class="text-[10px] font-bold tracking-[0.24em] text-flame uppercase"
                    >
                        How ordering works
                    </p>
                    <p class="mt-3 text-sm leading-relaxed text-cream-dim">
                        Pick a piece, choose your size, then tap order. Your
                        message opens in WhatsApp and the team confirms stock,
                        payment and delivery.
                    </p>
                </div>
                <div>
                    <p
                        class="text-[10px] font-bold tracking-[0.24em] text-flame uppercase"
                    >
                        Delivery
                    </p>
                    <p class="mt-3 text-sm leading-relaxed text-cream-dim">
                        Same-day courier within Nairobi and countrywide delivery
                        in 1–3 days. Pickup is available in Westlands by
                        arrangement.
                    </p>
                </div>
                <div>
                    <p
                        class="text-[10px] font-bold tracking-[0.24em] text-flame uppercase"
                    >
                        Sizing
                    </p>
                    <p class="mt-3 text-sm leading-relaxed text-cream-dim">
                        Apparel runs true to size with a relaxed fit. Need exact
                        measurements? Ask before you order and we'll send the
                        size chart.
                    </p>
                    <a
                        href="https://wa.me/254705407130?text=Hi%20Patiz%2C%20I%20need%20help%20with%20merch%20sizing"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-4 inline-flex items-center gap-2 text-[10px] font-bold tracking-[0.18em] text-flame uppercase hover:text-cream"
                    >
                        Ask on WhatsApp
                        <ArrowRight class="size-3.5" />
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="border-y border-cream/10 bg-ink-900 py-16">
        <div
            class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-6 px-5 text-center sm:flex-row sm:px-8 sm:text-left"
        >
            <div>
                <p class="text-[10px] font-bold tracking-[0.3em] text-flame uppercase">
                    Custom runs
                </p>
                <p class="mt-2 font-display text-3xl leading-tight text-cream uppercase">
                    Need a team or event drop?
                </p>
                <p class="mt-2 text-sm text-cream-dim">
                    Bulk tees, staff hoodies and branded event merch can be
                    produced to order.
                </p>
            </div>
            <Link
                href="/contact"
                class="inline-flex shrink-0 items-center gap-2 rounded-full border border-cream/25 px-7 py-4 text-[11px] font-bold tracking-[0.2em] text-cream uppercase transition-all hover:border-flame hover:text-flame"
            >
                Talk merch
            </Link>
        </div>
    </section>
</template>
