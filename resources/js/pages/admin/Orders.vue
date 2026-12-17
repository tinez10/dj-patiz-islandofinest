<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { CheckCircle2, Clock, MapPin, Package, Phone, Receipt, Truck, XCircle } from '@lucide/vue';
import AdminPagination from '@/components/AdminPagination.vue';
import { Badge } from '@/components/ui/badge';
import { formatDate, formatPrice } from '@/lib/format';
import type { Paginated } from '@/types/models';

type AdminOrder = {
    id: number;
    order_number: string;
    product_name: string;
    size: string | null;
    color: string | null;
    quantity: number;
    total: string;
    delivery_zone_name: string;
    delivery_address: string;
    delivery_fee: string;
    customer_name: string;
    customer_phone: string;
    mpesa_phone: string;
    mpesa_receipt: string | null;
    status: string;
    paid_at: string | null;
    created_at: string | null;
};

defineProps<{
    orders: Paginated<AdminOrder>;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Orders', href: '/admin/orders' },
        ],
    },
});

const statuses = [
    { value: 'pending_payment', label: 'Pending payment' },
    { value: 'paid', label: 'Paid' },
    { value: 'processing', label: 'Processing' },
    { value: 'shipped', label: 'On the way' },
    { value: 'delivered', label: 'Delivered' },
    { value: 'cancelled', label: 'Cancelled' },
    { value: 'failed', label: 'Failed' },
];

function statusLabel(value: string): string {
    return statuses.find((s) => s.value === value)?.label ?? value;
}

function statusVariant(value: string): 'default' | 'secondary' | 'destructive' | 'outline' {
    if (value === 'paid' || value === 'delivered') return 'default';
    if (value === 'failed' || value === 'cancelled') return 'destructive';
    if (value === 'pending_payment') return 'outline';
    return 'secondary';
}

function updateStatus(order: AdminOrder, status: string): void {
    router.patch(`/admin/orders/${order.id}`, { status }, { preserveScroll: true });
}
</script>

<template>
    <Head title="Orders" />

    <div class="flex h-full flex-1 flex-col gap-5 overflow-x-auto p-4 md:p-6">
        <div>
            <p class="text-xs font-medium tracking-[0.24em] text-muted-foreground uppercase">Merch</p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight md:text-3xl">Orders</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                M-Pesa merch orders and delivery details. When a customer pays, the M-Pesa receipt appears here.
            </p>
        </div>

        <div v-if="!orders.data.length" class="flex flex-col items-center gap-2 rounded-lg border border-dashed px-6 py-16 text-center">
            <Package class="size-7 text-muted-foreground" />
            <p class="text-sm font-medium">No orders yet</p>
            <p class="max-w-xs text-xs text-muted-foreground">
                Orders placed from the merchandise page will show up here.
            </p>
        </div>

        <div class="space-y-3">
            <article
                v-for="order in orders.data"
                :key="order.id"
                class="rounded-lg border bg-card p-4"
            >
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-sm font-semibold">{{ order.order_number }}</h2>
                            <Badge :variant="statusVariant(order.status)">{{ statusLabel(order.status) }}</Badge>
                            <span v-if="order.mpesa_receipt" class="inline-flex items-center gap-1 text-[11px] text-muted-foreground">
                                <Receipt class="size-3" /> {{ order.mpesa_receipt }}
                            </span>
                        </div>
                        <p class="mt-1 text-sm text-foreground">
                            {{ order.product_name }}
                            <span v-if="order.size" class="text-muted-foreground"> · Size {{ order.size }}</span>
                            <span v-if="order.color" class="text-muted-foreground"> · {{ order.color }}</span>
                            <span class="text-muted-foreground"> · Qty {{ order.quantity }}</span>
                        </p>
                    </div>
                    <div class="text-left sm:text-right">
                        <p class="font-semibold">{{ formatPrice(order.total) }}</p>
                        <p class="text-[11px] text-muted-foreground">
                            {{ order.created_at ? formatDate(order.created_at) : '' }}
                        </p>
                    </div>
                </div>

                <div class="mt-3 grid gap-3 text-xs text-muted-foreground md:grid-cols-3">
                    <div class="flex gap-2">
                        <MapPin class="mt-0.5 size-3.5 shrink-0" />
                        <div>
                            <p class="font-medium text-foreground">
                                {{ order.delivery_zone_name }}
                                <span class="font-normal text-muted-foreground">
                                    ({{ Number(order.delivery_fee) === 0 ? 'free delivery' : formatPrice(order.delivery_fee) }})
                                </span>
                            </p>
                            <p class="mt-0.5">{{ order.delivery_address }}</p>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <Phone class="mt-0.5 size-3.5 shrink-0" />
                        <div>
                            <p class="font-medium text-foreground">{{ order.customer_name }}</p>
                            <p class="mt-0.5">M-Pesa: {{ order.mpesa_phone }}</p>
                            <p>Contact: {{ order.customer_phone }}</p>
                        </div>
                    </div>
                    <div class="flex items-end gap-2 md:justify-end">
                        <label class="w-full max-w-[220px]">
                            <span class="mb-1 block text-[10px] font-medium tracking-[0.14em] uppercase">Update status</span>
                            <select
                                :value="order.status"
                                class="h-9 w-full rounded-md border bg-background px-3 text-sm"
                                @change="updateStatus(order, ($event.target as HTMLSelectElement).value)"
                            >
                                <option v-for="s in statuses" :key="s.value" :value="s.value">
                                    {{ s.label }}
                                </option>
                            </select>
                        </label>
                    </div>
                </div>
            </article>
        </div>

        <AdminPagination :paginator="orders" />
    </div>
</template>
