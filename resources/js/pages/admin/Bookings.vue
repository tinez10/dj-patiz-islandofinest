<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    CalendarDays,
    Check,
    Mail,
    MapPin,
    Phone,
    Trash2,
    Users,
    Wallet,
} from '@lucide/vue';
import AdminPagination from '@/components/AdminPagination.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { formatDate, formatPrice } from '@/lib/format';
import type { Booking, Paginated } from '@/types/models';

const props = defineProps<{
    bookings: Paginated<Booking>;
    statuses: string[];
    filters: { status: string };
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Bookings', href: '/admin/bookings' },
        ],
    },
});

const statusClasses: Record<string, string> = {
    pending:
        'border-amber-500/25 bg-amber-500/10 text-amber-700 dark:text-amber-300',
    confirmed:
        'border-emerald-500/25 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300',
    completed: 'border-sky-500/25 bg-sky-500/10 text-sky-700 dark:text-sky-300',
    cancelled:
        'border-rose-500/25 bg-rose-500/10 text-rose-700 dark:text-rose-300',
};

function updateStatus(booking: Booking, status: string): void {
    router.patch(
        `/admin/bookings/${booking.id}`,
        { status },
        { preserveScroll: true },
    );
}

function destroy(booking: Booking): void {
    if (!confirm(`Delete the booking request from ${booking.name}?`)) {
        return;
    }

    router.delete(`/admin/bookings/${booking.id}`, { preserveScroll: true });
}
</script>

<template>
    <Head title="Bookings" />

    <div class="flex h-full flex-1 flex-col gap-5 overflow-x-auto p-4 md:p-6">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <p
                    class="text-xs font-medium tracking-[0.24em] text-muted-foreground uppercase"
                >
                    Enquiries
                </p>
                <h1 class="mt-1 text-2xl font-semibold tracking-tight md:text-3xl">
                    Bookings
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    {{ bookings.total }} request{{ bookings.total === 1 ? '' : 's' }}
                    in total. Update a status to keep the pipeline tidy.
                </p>
            </div>
            <Button as-child variant="outline" size="sm">
                <Link href="/booking" target="_blank">Open public form</Link>
            </Button>
        </div>

        <div class="flex flex-wrap items-center gap-1.5">
            <Link
                href="/admin/bookings"
                preserve-scroll
                class="inline-flex h-8 items-center rounded-full border px-3 text-xs font-medium transition-colors"
                :class="
                    !filters.status
                        ? 'border-primary bg-primary text-primary-foreground'
                        : 'border-border text-muted-foreground hover:bg-accent hover:text-accent-foreground'
                "
            >
                All
            </Link>
            <Link
                v-for="status in statuses"
                :key="status"
                :href="`/admin/bookings?status=${status}`"
                preserve-scroll
                class="inline-flex h-8 items-center rounded-full border px-3 text-xs font-medium capitalize transition-colors"
                :class="
                    filters.status === status
                        ? 'border-primary bg-primary text-primary-foreground'
                        : 'border-border text-muted-foreground hover:bg-accent hover:text-accent-foreground'
                "
            >
                {{ status }}
            </Link>
        </div>

        <Card class="overflow-hidden py-0">
            <CardContent class="p-0">
                <div v-if="bookings.data.length" class="divide-y divide-border">
                    <article
                        v-for="booking in bookings.data"
                        :key="booking.id"
                        class="p-4 md:p-5"
                    >
                        <div class="grid gap-4 xl:grid-cols-[1.3fr_1fr_auto]">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-sm font-semibold">
                                        {{ booking.name }}
                                    </h2>
                                    <Badge
                                        variant="outline"
                                        class="capitalize"
                                        :class="statusClasses[booking.status]"
                                    >
                                        {{ booking.status }}
                                    </Badge>
                                    <span class="text-[11px] text-muted-foreground">
                                        Received {{ formatDate(booking.created_at) }}
                                    </span>
                                </div>
                                <p class="mt-1 text-sm text-muted-foreground">
                                    {{ booking.event_type }}
                                </p>
                                <div
                                    class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs text-muted-foreground"
                                >
                                    <a
                                        :href="`mailto:${booking.email}`"
                                        class="flex items-center gap-1.5 hover:text-foreground"
                                    >
                                        <Mail class="size-3.5" />
                                        {{ booking.email }}
                                    </a>
                                    <a
                                        :href="`tel:${booking.phone}`"
                                        class="flex items-center gap-1.5 hover:text-foreground"
                                    >
                                        <Phone class="size-3.5" />
                                        {{ booking.phone }}
                                    </a>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3 text-xs sm:grid-cols-4 xl:grid-cols-2">
                                <div>
                                    <p
                                        class="text-[10px] font-medium tracking-wide text-muted-foreground uppercase"
                                    >
                                        Event date
                                    </p>
                                    <p class="mt-0.5 flex items-center gap-1.5 text-sm">
                                        <CalendarDays class="size-3.5 text-muted-foreground" />
                                        {{ formatDate(booking.event_date) }}
                                    </p>
                                </div>
                                <div>
                                    <p
                                        class="text-[10px] font-medium tracking-wide text-muted-foreground uppercase"
                                    >
                                        Guests
                                    </p>
                                    <p class="mt-0.5 flex items-center gap-1.5 text-sm">
                                        <Users class="size-3.5 text-muted-foreground" />
                                        {{ booking.guests ?? '—' }}
                                    </p>
                                </div>
                                <div>
                                    <p
                                        class="text-[10px] font-medium tracking-wide text-muted-foreground uppercase"
                                    >
                                        Venue
                                    </p>
                                    <p class="mt-0.5 flex items-center gap-1.5 text-sm">
                                        <MapPin class="size-3.5 text-muted-foreground" />
                                        <span class="truncate">{{
                                            booking.venue ?? 'TBC'
                                        }}</span>
                                    </p>
                                </div>
                                <div>
                                    <p
                                        class="text-[10px] font-medium tracking-wide text-muted-foreground uppercase"
                                    >
                                        Budget
                                    </p>
                                    <p class="mt-0.5 flex items-center gap-1.5 text-sm">
                                        <Wallet class="size-3.5 text-muted-foreground" />
                                        {{ formatPrice(booking.budget) }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-2">
                                <select
                                    :value="booking.status"
                                    class="h-9 rounded-md border bg-background px-2 text-xs capitalize shadow-xs"
                                    aria-label="Booking status"
                                    @change="
                                        updateStatus(
                                            booking,
                                            ($event.target as HTMLSelectElement)
                                                .value,
                                        )
                                    "
                                >
                                    <option
                                        v-for="status in statuses"
                                        :key="status"
                                        :value="status"
                                        class="capitalize"
                                    >
                                        {{ status }}
                                    </option>
                                </select>
                                <Button
                                    variant="ghost"
                                    size="icon"
                                    class="text-muted-foreground hover:text-destructive"
                                    aria-label="Delete booking"
                                    @click="destroy(booking)"
                                >
                                    <Trash2 class="size-4" />
                                </Button>
                            </div>
                        </div>

                        <p
                            v-if="booking.city"
                            class="mt-2 text-xs text-muted-foreground"
                        >
                            {{ booking.city }}
                        </p>

                        <details
                            v-if="booking.message"
                            class="group mt-3 rounded-md border bg-muted/30 px-3 py-2"
                        >
                            <summary
                                class="flex cursor-pointer list-none items-center gap-1.5 text-xs font-medium text-muted-foreground group-open:text-foreground"
                            >
                                <Check class="size-3.5" />
                                Read the brief
                            </summary>
                            <p
                                class="mt-2 text-xs leading-relaxed whitespace-pre-line text-muted-foreground"
                            >
                                {{ booking.message }}
                            </p>
                        </details>
                    </article>
                </div>

                <div
                    v-else
                    class="flex flex-col items-center gap-2 px-6 py-16 text-center"
                >
                    <CalendarDays class="size-7 text-muted-foreground" />
                    <p class="text-sm font-medium">No bookings here</p>
                    <p class="max-w-sm text-xs text-muted-foreground">
                        {{
                            filters.status
                                ? `There are no ${filters.status} bookings right now.`
                                : 'New booking requests from the website will land here.'
                        }}
                    </p>
                    <Button
                        v-if="filters.status"
                        as-child
                        variant="outline"
                        size="sm"
                        class="mt-2"
                    >
                        <Link href="/admin/bookings">Show all bookings</Link>
                    </Button>
                </div>
            </CardContent>
        </Card>

        <AdminPagination :paginator="bookings" />
    </div>
</template>
