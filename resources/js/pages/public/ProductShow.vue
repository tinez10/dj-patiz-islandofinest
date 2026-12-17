<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    ArrowLeft,
    Check,
    CreditCard,
    MapPin,
    MessageCircle,
    Package,
    Phone,
    ShieldCheck,
    Truck,
} from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import InputError from '@/components/InputError.vue';
import ProductCard from '@/components/public/ProductCard.vue';
import { formatPrice } from '@/lib/format';
import type { DeliveryZone, Product } from '@/types/models';

const props = defineProps<{
    product: Product;
    related: Product[];
    deliveryZones: DeliveryZone[];
}>();

const selectedSize = ref<string | null>(
    props.product.sizes?.length ? props.product.sizes[0] : null,
);
const selectedColor = ref<string | null>(
    props.product.colors?.length ? props.product.colors[0] : null,
);

const form = useForm({
    product_id: props.product.id,
    size: selectedSize.value ?? '',
    color: selectedColor.value ?? '',
    quantity: 1,
    customer_name: '',
    customer_phone: '',
    customer_email: '',
    delivery_zone_id: props.deliveryZones[0]?.id ?? '',
    delivery_address: '',
    mpesa_phone: '',
    notes: '',
});

watch(selectedSize, (value) => {
    form.size = value ?? '';
});

watch(selectedColor, (value) => {
    form.color = value ?? '';
});

const selectedZone = computed(
    () =>
        props.deliveryZones.find(
            (zone) => Number(zone.id) === Number(form.delivery_zone_id),
        ) ?? null,
);

const subtotal = computed(
    () => Number(props.product.price) * Math.max(1, Number(form.quantity || 1)),
);
const deliveryFee = computed(() => Number(selectedZone.value?.fee ?? 0));
const total = computed(() => subtotal.value + deliveryFee.value);

const orderWhatsApp = computed(() => {
    const size = selectedSize.value ? ` in size ${selectedSize.value}` : '';
    const color = selectedColor.value ? ` in ${selectedColor.value}` : '';
    const message = `Hi Patiz, I'd like to order the ${props.product.name}${size}${color} (${formatPrice(props.product.price)}). Is it available?`;

    return `https://wa.me/254705407130?text=${encodeURIComponent(message)}`;
});

function useSamePhone(): void {
    form.mpesa_phone = form.customer_phone;
}

function submit(): void {
    form.post('/orders', {
        preserveScroll: true,
    });
}

const details = [
    {
        icon: Truck,
        title: 'Nairobi & countrywide delivery',
        text: 'Free delivery within Nairobi. Affordable delivery across Kenya depending on your location.',
    },
    {
        icon: ShieldCheck,
        title: 'Secure M-Pesa payment',
        text: 'You get an STK prompt on your phone. Confirm with your PIN to pay.',
    },
    {
        icon: Package,
        title: 'Easy exchanges',
        text: 'Wrong size? Unworn pieces can be exchanged within 7 days.',
    },
];

const inputClass =
    'mt-1.5 h-11 w-full rounded-sm border border-cream/15 bg-ink-900 px-3 text-sm text-cream placeholder:text-cream-dim/40 focus:border-flame focus:outline-none';
</script>

<template>
    <Head :title="product.name">
        <meta
            name="description"
            :content="`${product.name} — ${product.description}`"
        />
    </Head>

    <section class="relative overflow-hidden pt-28 pb-16 sm:pt-36">
        <div class="absolute inset-0 bg-grid opacity-40" />
        <div
            class="absolute -top-24 right-0 h-80 w-80 rounded-full bg-flame/10 blur-[110px]"
        />
        <div class="relative mx-auto max-w-7xl px-5 sm:px-8">
            <div
                class="flex flex-wrap items-center gap-2 text-[10px] font-semibold tracking-[0.2em] text-cream-dim uppercase"
            >
                <Link href="/merchandise" class="transition-colors hover:text-flame"
                    >Merch</Link
                >
                <span class="text-cream-dim/40">/</span>
                <span class="text-flame">{{ product.category }}</span>
            </div>

            <div class="mt-8 grid gap-10 lg:grid-cols-2 lg:gap-14">
                <div class="relative">
                    <div
                        class="relative aspect-[4/5] overflow-hidden rounded-sm border border-cream/10 bg-ink-850"
                    >
                        <img
                            v-if="product.image"
                            :src="product.image"
                            :alt="product.name"
                            class="h-full w-full object-cover"
                        />
                        <div
                            v-else
                            class="flex h-full w-full items-center justify-center bg-gradient-to-br from-ink-800 to-ink-950"
                        >
                            <span class="font-display text-6xl text-cream/15 uppercase"
                                >IF</span
                            >
                        </div>
                        <span
                            v-if="product.is_featured"
                            class="absolute top-4 left-4 rounded-full bg-gradient-to-r from-flame via-gold to-reggae-red px-3 py-1.5 text-[9px] font-bold tracking-[0.2em] text-ink-950 uppercase"
                            >Featured drop</span
                        >
                        <span
                            v-if="!product.in_stock"
                            class="absolute top-4 right-4 rounded-full bg-ink-950/80 px-3 py-1.5 text-[9px] font-bold tracking-[0.2em] text-cream uppercase backdrop-blur"
                            >Sold out</span
                        >
                    </div>

                    <div class="mt-6 grid gap-4 border-t border-cream/10 pt-6 sm:grid-cols-3">
                        <div v-for="detail in details" :key="detail.title">
                            <component :is="detail.icon" class="size-5 text-flame" />
                            <p class="mt-2 text-xs font-semibold text-cream">
                                {{ detail.title }}
                            </p>
                            <p class="mt-1 text-[11px] leading-relaxed text-cream-dim">
                                {{ detail.text }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="lg:pt-2">
                    <p class="text-[10px] font-bold tracking-[0.3em] text-flame uppercase">
                        {{ product.category }}
                    </p>
                    <h1
                        class="mt-3 font-display text-[clamp(2.2rem,5vw,3.8rem)] leading-[0.95] tracking-wide text-cream uppercase"
                    >
                        {{ product.name }}
                    </h1>
                    <p class="mt-4 font-display text-2xl text-flame">
                        {{ formatPrice(product.price) }}
                    </p>
                    <p class="mt-5 max-w-xl text-sm leading-relaxed text-cream-dim sm:text-base">
                        {{ product.description }}
                    </p>

                    <div
                        v-if="!product.in_stock"
                        class="mt-8 rounded-sm border border-cream/15 bg-ink-850 p-6"
                    >
                        <p class="font-display text-xl text-cream uppercase">Sold out</p>
                        <p class="mt-2 text-sm text-cream-dim">
                            This piece is out of stock right now. Message the team to ask about the next drop.
                        </p>
                        <a
                            :href="orderWhatsApp"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-5 inline-flex items-center gap-2 rounded-full border border-cream/20 px-6 py-3 text-[10px] font-bold tracking-[0.18em] text-cream uppercase hover:border-flame hover:text-flame"
                        >
                            <MessageCircle class="size-4" />
                            Ask on WhatsApp
                        </a>
                    </div>

                    <form
                        v-else
                        class="mt-8 space-y-5 rounded-sm border border-cream/10 bg-ink-850 p-5 sm:p-6"
                        @submit.prevent="submit"
                    >
                        <div>
                            <p class="text-[10px] font-bold tracking-[0.24em] text-cream uppercase">
                                {{ product.sizes?.length ? 'Choose a size' : 'One size' }}
                            </p>
                            <div
                                v-if="product.sizes && product.sizes.length"
                                class="mt-3 flex flex-wrap gap-2"
                            >
                                <button
                                    v-for="size in product.sizes"
                                    :key="size"
                                    type="button"
                                    class="flex min-w-12 items-center justify-center rounded-sm border px-4 py-2.5 text-xs font-semibold tracking-[0.1em] uppercase transition-colors"
                                    :class="
                                        selectedSize === size
                                            ? 'border-flame bg-flame text-ink-950'
                                            : 'border-cream/20 text-cream hover:border-flame/60'
                                    "
                                    @click="selectedSize = size"
                                >
                                    {{ size }}
                                </button>
                            </div>
                            <InputError :message="form.errors.size" class="mt-2" />
                        </div>

                        <div v-if="product.colors && product.colors.length">
                            <p class="text-[10px] font-bold tracking-[0.24em] text-cream uppercase">
                                Choose a colour
                            </p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <button
                                    v-for="color in product.colors"
                                    :key="color"
                                    type="button"
                                    class="flex items-center justify-center rounded-sm border px-4 py-2.5 text-xs font-semibold tracking-[0.1em] uppercase transition-colors"
                                    :class="
                                        selectedColor === color
                                            ? 'border-flame bg-flame text-ink-950'
                                            : 'border-cream/20 text-cream hover:border-flame/60'
                                    "
                                    @click="selectedColor = color"
                                >
                                    {{ color }}
                                </button>
                            </div>
                            <InputError :message="form.errors.color" class="mt-2" />
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="quantity" class="text-[10px] font-bold tracking-[0.18em] text-cream-dim uppercase">Quantity</label>
                                <input
                                    id="quantity"
                                    v-model.number="form.quantity"
                                    type="number"
                                    min="1"
                                    max="10"
                                    :class="inputClass"
                                />
                                <InputError :message="form.errors.quantity" class="mt-1" />
                            </div>
                            <div>
                                <label for="delivery_zone_id" class="text-[10px] font-bold tracking-[0.18em] text-cream-dim uppercase">Delivery location</label>
                                <select id="delivery_zone_id" v-model="form.delivery_zone_id" :class="inputClass">
                                    <option
                                        v-for="zone in deliveryZones"
                                        :key="zone.id"
                                        :value="zone.id"
                                    >
                                        {{ zone.name }} — {{ Number(zone.fee) === 0 ? 'Free delivery' : `KSh ${Number(zone.fee).toLocaleString()}` }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.delivery_zone_id" class="mt-1" />
                            </div>
                        </div>

                        <div>
                            <label for="delivery_address" class="text-[10px] font-bold tracking-[0.18em] text-cream-dim uppercase">Delivery address / landmark</label>
                            <textarea
                                id="delivery_address"
                                v-model="form.delivery_address"
                                rows="2"
                                placeholder="Estate, building, street or a clear landmark..."
                                class="mt-1.5 w-full rounded-sm border border-cream/15 bg-ink-900 px-3 py-2.5 text-sm text-cream placeholder:text-cream-dim/40 focus:border-flame focus:outline-none"
                            />
                            <p class="mt-1.5 text-[11px] text-cream-dim">
                                <span class="text-flame">Free within Nairobi.</span> Outside Nairobi, delivery fee depends on your location.
                            </p>
                            <InputError :message="form.errors.delivery_address" class="mt-1" />
                        </div>

                        <div class="border-t border-cream/10 pt-5">
                            <p class="text-[10px] font-bold tracking-[0.24em] text-cream uppercase">Your details</p>
                            <div class="mt-3 grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="customer_name" class="text-[10px] font-bold tracking-[0.18em] text-cream-dim uppercase">Full name</label>
                                    <input id="customer_name" v-model="form.customer_name" type="text" required :class="inputClass" placeholder="Your name" />
                                    <InputError :message="form.errors.customer_name" class="mt-1" />
                                </div>
                                <div>
                                    <label for="customer_phone" class="text-[10px] font-bold tracking-[0.18em] text-cream-dim uppercase">Phone number</label>
                                    <input id="customer_phone" v-model="form.customer_phone" type="tel" required :class="inputClass" placeholder="07XX XXX XXX" />
                                    <InputError :message="form.errors.customer_phone" class="mt-1" />
                                </div>
                            </div>
                            <div class="mt-4">
                                <label for="customer_email" class="text-[10px] font-bold tracking-[0.18em] text-cream-dim uppercase">Email <span class="font-normal normal-case tracking-normal">(optional)</span></label>
                                <input id="customer_email" v-model="form.customer_email" type="email" :class="inputClass" placeholder="you@example.com" />
                                <InputError :message="form.errors.customer_email" class="mt-1" />
                            </div>
                        </div>

                        <div class="border-t border-cream/10 pt-5">
                            <div class="flex items-end justify-between gap-3">
                                <div>
                                    <p class="flex items-center gap-2 text-[10px] font-bold tracking-[0.24em] text-cream uppercase">
                                        <CreditCard class="size-3.5 text-flame" />
                                        Pay with M-Pesa
                                    </p>
                                    <p class="mt-1 text-[11px] text-cream-dim">You'll get a prompt on your phone to enter your M-Pesa PIN.</p>
                                </div>
                                <button
                                    type="button"
                                    class="shrink-0 text-[10px] font-semibold tracking-[0.14em] text-flame uppercase hover:text-cream"
                                    @click="useSamePhone"
                                >
                                    Same as phone
                                </button>
                            </div>
                            <div class="mt-3">
                                <label for="mpesa_phone" class="text-[10px] font-bold tracking-[0.18em] text-cream-dim uppercase">M-Pesa number</label>
                                <div class="relative mt-1.5">
                                    <Phone class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-cream-dim/50" />
                                    <input
                                        id="mpesa_phone"
                                        v-model="form.mpesa_phone"
                                        type="tel"
                                        required
                                        class="h-11 w-full rounded-sm border border-cream/15 bg-ink-900 pr-3 pl-10 text-sm text-cream placeholder:text-cream-dim/40 focus:border-flame focus:outline-none"
                                        placeholder="07XX XXX XXX"
                                    />
                                </div>
                                <InputError :message="form.errors.mpesa_phone" class="mt-1" />
                            </div>
                        </div>

                        <div class="rounded-sm border border-cream/10 bg-ink-900 p-4">
                            <div class="flex items-center justify-between text-sm text-cream-dim">
                                <span>Subtotal ({{ form.quantity || 1 }} item{{ Number(form.quantity) === 1 ? '' : 's' }})</span>
                                <span class="text-cream">{{ formatPrice(subtotal) }}</span>
                            </div>
                            <div class="mt-2 flex items-center justify-between text-sm text-cream-dim">
                                <span class="flex items-center gap-1.5">
                                    <MapPin class="size-3.5 text-flame" />
                                    Delivery{{ selectedZone ? ` — ${selectedZone.name}` : '' }}
                                </span>
                                <span :class="deliveryFee === 0 ? 'font-semibold text-flame' : 'text-cream'">
                                    {{ deliveryFee === 0 ? 'Free' : formatPrice(deliveryFee) }}
                                </span>
                            </div>
                            <div class="mt-3 flex items-center justify-between border-t border-cream/10 pt-3">
                                <span class="text-[10px] font-bold tracking-[0.2em] text-cream uppercase">Total</span>
                                <span class="font-display text-2xl text-flame">{{ formatPrice(total) }}</span>
                            </div>
                        </div>

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="group flex w-full items-center justify-center gap-3 rounded-full bg-flame px-7 py-4 text-[11px] font-bold tracking-[0.2em] text-ink-950 uppercase transition-all hover:bg-cream disabled:opacity-60"
                        >
                            <CreditCard class="size-4" />
                            {{ form.processing ? 'Sending M-Pesa prompt…' : `Pay ${formatPrice(total)} with M-Pesa` }}
                        </button>

                        <p class="text-center text-[10px] leading-relaxed tracking-[0.08em] text-cream-dim uppercase">
                            By paying you confirm your order. Your M-Pesa confirmation will show on your phone.
                        </p>

                        <div class="flex items-center justify-center">
                            <a
                                :href="orderWhatsApp"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 text-[10px] font-semibold tracking-[0.16em] text-cream-dim uppercase hover:text-flame"
                            >
                                <MessageCircle class="size-3.5" />
                                Need help? Order on WhatsApp
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section v-if="related.length" class="pb-20 sm:pb-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div class="flex items-end justify-between gap-4 border-t border-cream/10 pt-10">
                <h2 class="font-display text-2xl tracking-wide text-cream uppercase sm:text-3xl">
                    More from the drop
                </h2>
                <Link
                    href="/merchandise"
                    class="text-[10px] font-bold tracking-[0.2em] text-flame uppercase hover:text-cream"
                    >View all</Link
                >
            </div>
            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <ProductCard v-for="item in related" :key="item.id" :product="item" />
            </div>
        </div>
    </section>
</template>
