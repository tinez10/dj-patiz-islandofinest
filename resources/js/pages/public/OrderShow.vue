<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    CheckCircle2,
    Clock,
    LoaderCircle,
    MapPin,
    Package,
    Phone,
    Receipt,
    XCircle,
} from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { formatPrice } from '@/lib/format';
import type { Order } from '@/types/models';

const props = defineProps<{
    order: Order;
    mpesaConfigured: boolean;
}>();

const status = ref(props.order.status);
const receipt = ref(props.order.mpesa_receipt);
const message = ref(props.order.mpesa_result_desc);
const checking = ref(false);
let timer: number | undefined;

const paid = computed(() => status.value === 'paid');
const failed = computed(() => status.value === 'failed' || status.value === 'cancelled');
const pending = computed(() => !paid.value && !failed.value);

const statusLabel = computed(() => {
    const labels: Record<string, string> = {
        pending_payment: 'Waiting for M-Pesa payment',
        paid: 'Payment received',
        processing: 'Being prepared',
        shipped: 'On the way',
        delivered: 'Delivered',
        cancelled: 'Cancelled',
        failed: 'Payment not completed',
    };

    return labels[status.value] ?? status.value;
});

async function checkStatus(): Promise<void> {
    if (checking.value || paid.value) {
        return;
    }

    checking.value = true;

    try {
        const response = await fetch(`/orders/${props.order.order_number}/status`, {
            headers: { Accept: 'application/json' },
        });

        if (response.ok) {
            const data = (await response.json()) as {
                status: string;
                paid: boolean;
                receipt: string | null;
                message: string | null;
            };

            status.value = data.status;
            receipt.value = data.receipt;
            message.value = data.message;

            if (data.paid || data.status === 'failed' || data.status === 'cancelled') {
                stopPolling();
            }
        }
    } finally {
        checking.value = false;
    }
}

function stopPolling(): void {
    if (timer) {
        window.clearInterval(timer);
        timer = undefined;
    }
}

onMounted(() => {
    if (pending.value) {
        void checkStatus();
        timer = window.setInterval(() => void checkStatus(), 5000);
    }
});

onBeforeUnmount(stopPolling);
</script>

<template>
    <Head :title="`Order ${order.order_number}`" />

    <section class="relative overflow-hidden pt-28 pb-20 sm:pt-36">
        <div class="absolute inset-0 bg-grid opacity-40" />
        <div class="relative mx-auto max-w-3xl px-5 sm:px-8">
            <p class="text-[10px] font-bold tracking-[0.3em] text-flame uppercase">Order status</p>
            <h1 class="mt-3 font-display text-[clamp(2rem,5vw,3.5rem)] leading-[0.95] tracking-wide text-cream uppercase">
                {{ paid ? 'Payment confirmed' : failed ? 'Payment not completed' : 'Confirm on your phone' }}
            </h1>
            <p class="mt-4 text-sm leading-relaxed text-cream-dim">
                Order <span class="font-semibold text-cream">{{ order.order_number }}</span>
                <span v-if="pending"> — check your phone for the M-Pesa prompt and enter your PIN.</span>
                <span v-else-if="paid"> — we've received your payment. The team will reach out about delivery.</span>
            </p>

            <div class="mt-8 rounded-sm border border-cream/10 bg-ink-850 p-6 sm:p-8">
                <div class="flex items-start gap-4">
                    <div
                        class="flex size-12 shrink-0 items-center justify-center rounded-full"
                        :class="paid ? 'bg-flame/15 text-flame' : failed ? 'bg-red-500/15 text-red-400' : 'bg-gold/15 text-gold'"
                    >
                        <CheckCircle2 v-if="paid" class="size-6" />
                        <XCircle v-else-if="failed" class="size-6" />
                        <LoaderCircle v-else class="size-6 animate-spin" />
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-cream">{{ statusLabel }}</p>
                        <p class="mt-1 text-sm text-cream-dim">
                            {{ message || (pending ? 'Waiting for confirmation from M-Pesa...' : '') }}
                        </p>
                        <p v-if="receipt" class="mt-2 inline-flex items-center gap-2 rounded-sm bg-ink-900 px-3 py-1.5 text-xs text-cream">
                            <Receipt class="size-3.5 text-flame" />
                            M-Pesa receipt: <span class="font-semibold">{{ receipt }}</span>
                        </p>
                        <p
                            v-if="!mpesaConfigured && pending"
                            class="mt-3 rounded-sm border border-gold/30 bg-gold/5 px-3 py-2 text-xs leading-relaxed text-cream-dim"
                        >
                            M-Pesa is not configured on this site yet. Your order has been saved — the team will contact you to complete payment.
                        </p>
                    </div>
                </div>

                <div class="mt-8 grid gap-6 border-t border-cream/10 pt-6 sm:grid-cols-2">
                    <div>
                        <p class="text-[9px] font-bold tracking-[0.2em] text-cream-dim uppercase">Item</p>
                        <p class="mt-2 font-display text-xl text-cream uppercase">{{ order.product_name }}</p>
                        <p class="mt-1 text-sm text-cream-dim">
                            {{ order.quantity }} × {{ formatPrice(order.product_price) }}
                            <span v-if="order.size"> · Size {{ order.size }}</span>
                            <span v-if="order.color"> · {{ order.color }}</span>
                        </p>
                    </div>
                    <div>
                        <p class="text-[9px] font-bold tracking-[0.2em] text-cream-dim uppercase">Total paid / to pay</p>
                        <p class="mt-2 font-display text-2xl text-flame">{{ formatPrice(order.total) }}</p>
                        <p class="mt-1 text-xs text-cream-dim">
                            Includes delivery: {{ Number(order.delivery_fee) === 0 ? 'Free' : formatPrice(order.delivery_fee) }}
                        </p>
                    </div>
                </div>

                <div class="mt-6 grid gap-4 border-t border-cream/10 pt-6 sm:grid-cols-2">
                    <div class="flex gap-3">
                        <MapPin class="mt-0.5 size-4 shrink-0 text-flame" />
                        <div>
                            <p class="text-xs font-semibold text-cream">{{ order.delivery_zone_name }}</p>
                            <p class="mt-1 text-xs leading-relaxed text-cream-dim">{{ order.delivery_address }}</p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <Phone class="mt-0.5 size-4 shrink-0 text-flame" />
                        <div>
                            <p class="text-xs font-semibold text-cream">{{ order.customer_name }}</p>
                            <p class="mt-1 text-xs text-cream-dim">M-Pesa: {{ order.mpesa_phone }}</p>
                            <p class="text-xs text-cream-dim">Contact: {{ order.customer_phone }}</p>
                        </div>
                    </div>
                </div>

                <div v-if="pending" class="mt-6 flex items-center gap-2 rounded-sm bg-ink-900 px-4 py-3 text-xs text-cream-dim">
                    <Clock class="size-4 text-gold" />
                    This page checks automatically every few seconds.
                    <button
                        type="button"
                        class="ml-auto font-semibold text-flame underline decoration-flame/30 underline-offset-2 hover:text-cream"
                        @click="checkStatus"
                    >
                        {{ checking ? 'Checking…' : 'Check now' }}
                    </button>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap gap-3">
                <Link
                    href="/merchandise"
                    class="inline-flex items-center gap-2 rounded-full bg-flame px-6 py-3 text-[10px] font-bold tracking-[0.18em] text-ink-950 uppercase hover:bg-cream"
                >
                    <Package class="size-4" />
                    Back to merch
                </Link>
                <a
                    :href="`https://wa.me/254705407130?text=${encodeURIComponent(`Hi Patiz, I placed order ${order.order_number} (${order.product_name}).`)}`"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-2 rounded-full border border-cream/20 px-6 py-3 text-[10px] font-bold tracking-[0.18em] text-cream uppercase hover:border-flame hover:text-flame"
                >
                    Message the team
                </a>
            </div>
        </div>
    </section>
</template>
