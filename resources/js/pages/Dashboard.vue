<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    ArrowUpRight,
    CalendarDays,
    Clock,
    Inbox,
    Mail,
    MapPin,
    Phone,
    Ticket,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { formatDate, formatTime } from '@/lib/format';
import type { Booking, ContactMessage, Event } from '@/types/models';

const props = defineProps<{
    stats: {
        pendingBookings: number;
        unreadMessages: number;
        subscribers: number;
        upcomingEvents: number;
    };
    recentBookings: Booking[];
    recentMessages: ContactMessage[];
    nextEvents: Event[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: '/dashboard',
            },
        ],
    },
});

const cards = computed(() => [
    {
        label: 'Pending bookings',
        value: props.stats.pendingBookings,
        href: '/admin/bookings',
        icon: Ticket,
        hint: 'Awaiting a response',
        tone: 'text-amber-600 bg-amber-500/10 dark:text-amber-400',
    },
    {
        label: 'Unread messages',
        value: props.stats.unreadMessages,
        href: '/admin/messages',
        icon: Inbox,
        hint: 'In the inbox',
        tone: 'text-sky-600 bg-sky-500/10 dark:text-sky-400',
    },
    {
        label: 'Subscribers',
        value: props.stats.subscribers,
        href: '/admin/messages',
        icon: Users,
        hint: 'On the mailing list',
        tone: 'text-violet-600 bg-violet-500/10 dark:text-violet-400',
    },
    {
        label: 'Upcoming events',
        value: props.stats.upcomingEvents,
        href: '/admin/events',
        icon: CalendarDays,
        hint: 'On the calendar',
        tone: 'text-emerald-600 bg-emerald-500/10 dark:text-emerald-400',
    },
]);

const statusClasses: Record<Booking['status'], string> = {
    pending:
        'border-amber-500/25 bg-amber-500/10 text-amber-700 dark:text-amber-300',
    confirmed:
        'border-emerald-500/25 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300',
    completed: 'border-sky-500/25 bg-sky-500/10 text-sky-700 dark:text-sky-300',
    cancelled:
        'border-rose-500/25 bg-rose-500/10 text-rose-700 dark:text-rose-300',
};

function statusClass(status: Booking['status']): string {
    return statusClasses[status] ?? statusClasses.pending;
}
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4 md:p-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p
                    class="text-xs font-medium tracking-[0.24em] text-muted-foreground uppercase"
                >
                    Command centre
                </p>
                <h1 class="mt-1 text-2xl font-semibold tracking-tight md:text-3xl">
                    Welcome back, Patiz
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Here is what is happening with the brand right now.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <Button as-child variant="outline" size="sm">
                    <Link href="/" target="_blank">
                        View website
                        <ArrowUpRight class="ml-1.5 size-3.5" />
                    </Link>
                </Button>
                <Button as-child size="sm">
                    <Link href="/admin/events">
                        Add an event
                        <ArrowRight class="ml-1.5 size-3.5" />
                    </Link>
                </Button>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <Link
                v-for="card in cards"
                :key="card.label"
                :href="card.href"
                class="group"
            >
                <Card class="h-full gap-4 py-5 transition-colors group-hover:border-primary/40">
                    <CardContent class="px-5">
                        <div class="flex items-start justify-between gap-3">
                            <span
                                class="flex size-10 items-center justify-center rounded-lg"
                                :class="card.tone"
                            >
                                <component :is="card.icon" class="size-5" />
                            </span>
                            <ArrowUpRight
                                class="size-4 text-muted-foreground/50 transition-colors group-hover:text-primary"
                            />
                        </div>
                        <p class="mt-4 text-3xl font-semibold tracking-tight tabular-nums">
                            {{ card.value }}
                        </p>
                        <p class="mt-0.5 text-sm font-medium">{{ card.label }}</p>
                        <p class="text-xs text-muted-foreground">{{ card.hint }}</p>
                    </CardContent>
                </Card>
            </Link>
        </div>

        <div class="grid gap-4 xl:grid-cols-2">
            <Card>
                <CardHeader class="flex-row items-start justify-between gap-4">
                    <div>
                        <CardTitle>Latest booking requests</CardTitle>
                        <CardDescription>
                            The five most recent enquiries from the website.
                        </CardDescription>
                    </div>
                    <Button as-child variant="ghost" size="sm">
                        <Link href="/admin/bookings">View all</Link>
                    </Button>
                </CardHeader>
                <CardContent>
                    <div
                        v-if="recentBookings.length"
                        class="divide-y divide-border"
                    >
                        <div
                            v-for="booking in recentBookings"
                            :key="booking.id"
                            class="flex items-start justify-between gap-4 py-3 first:pt-0 last:pb-0"
                        >
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium">
                                    {{ booking.name }}
                                    <span class="text-muted-foreground">·</span>
                                    <span class="font-normal text-muted-foreground">{{
                                        booking.event_type
                                    }}</span>
                                </p>
                                <p
                                    class="mt-0.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-muted-foreground"
                                >
                                    <span class="flex items-center gap-1">
                                        <CalendarDays class="size-3" />
                                        {{ formatDate(booking.event_date) }}
                                    </span>
                                    <span
                                        v-if="booking.guests"
                                        class="flex items-center gap-1"
                                    >
                                        <Users class="size-3" />
                                        {{ booking.guests }} guests
                                    </span>
                                </p>
                            </div>
                            <Badge
                                variant="outline"
                                class="shrink-0 capitalize"
                                :class="statusClass(booking.status)"
                            >
                                {{ booking.status }}
                            </Badge>
                        </div>
                    </div>
                    <p v-else class="py-6 text-center text-sm text-muted-foreground">
                        No booking requests yet.
                    </p>
                </CardContent>
            </Card>

            <Card>
                <CardHeader class="flex-row items-start justify-between gap-4">
                    <div>
                        <CardTitle>Latest messages</CardTitle>
                        <CardDescription>
                            Questions, press requests and everything else.
                        </CardDescription>
                    </div>
                    <Button as-child variant="ghost" size="sm">
                        <Link href="/admin/messages">Open inbox</Link>
                    </Button>
                </CardHeader>
                <CardContent>
                    <div
                        v-if="recentMessages.length"
                        class="divide-y divide-border"
                    >
                        <div
                            v-for="message in recentMessages"
                            :key="message.id"
                            class="flex items-start justify-between gap-4 py-3 first:pt-0 last:pb-0"
                        >
                            <div class="min-w-0">
                                <p class="flex items-center gap-2 truncate text-sm font-medium">
                                    <span
                                        v-if="!message.is_read"
                                        class="size-1.5 shrink-0 rounded-full bg-primary"
                                    />
                                    {{ message.name }}
                                    <span class="font-normal text-muted-foreground">{{
                                        message.subject
                                    }}</span>
                                </p>
                                <p class="mt-0.5 flex items-center gap-1 text-xs text-muted-foreground">
                                    <Mail class="size-3" />
                                    {{ message.email }}
                                </p>
                            </div>
                            <span class="shrink-0 text-[11px] text-muted-foreground">
                                {{ formatDate(message.created_at) }}
                            </span>
                        </div>
                    </div>
                    <p v-else class="py-6 text-center text-sm text-muted-foreground">
                        The inbox is empty.
                    </p>
                </CardContent>
            </Card>
        </div>

        <Card>
            <CardHeader class="flex-row items-start justify-between gap-4">
                <div>
                    <CardTitle>Next on the calendar</CardTitle>
                    <CardDescription>
                        The next three confirmed dates on the website.
                    </CardDescription>
                </div>
                <Button as-child variant="ghost" size="sm">
                    <Link href="/admin/events">Manage events</Link>
                </Button>
            </CardHeader>
            <CardContent>
                <div
                    v-if="nextEvents.length"
                    class="grid gap-3 md:grid-cols-3"
                >
                    <Link
                        v-for="event in nextEvents"
                        :key="event.id"
                        :href="`/events/${event.slug}`"
                        target="_blank"
                        class="group flex gap-4 rounded-lg border p-4 transition-colors hover:border-primary/40"
                    >
                        <div
                            class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-md bg-muted"
                        >
                            <span class="text-lg font-semibold leading-none">
                                {{ new Date(event.starts_at).getDate() }}
                            </span>
                            <span
                                class="mt-0.5 text-[10px] font-medium tracking-wide text-muted-foreground uppercase"
                            >
                                {{
                                    new Date(event.starts_at).toLocaleString(
                                        'en-KE',
                                        { month: 'short' },
                                    )
                                }}
                            </span>
                        </div>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium group-hover:text-primary">
                                {{ event.title }}
                            </p>
                            <p
                                class="mt-1 flex items-center gap-1 text-xs text-muted-foreground"
                            >
                                <MapPin class="size-3" />
                                <span class="truncate"
                                    >{{ event.venue }} · {{ event.city }}</span
                                >
                            </p>
                            <p
                                class="mt-0.5 flex items-center gap-1 text-xs text-muted-foreground"
                            >
                                <Clock class="size-3" />
                                {{ formatTime(event.starts_at) }}
                            </p>
                        </div>
                    </Link>
                </div>
                <div
                    v-else
                    class="flex flex-col items-center gap-3 py-8 text-center"
                >
                    <CalendarDays class="size-6 text-muted-foreground" />
                    <p class="text-sm text-muted-foreground">
                        Nothing on the calendar yet.
                    </p>
                    <Button as-child size="sm">
                        <Link href="/admin/events">Add the first event</Link>
                    </Button>
                </div>
            </CardContent>
        </Card>

        <div
            class="flex flex-col items-start justify-between gap-3 rounded-lg border border-dashed p-4 text-sm sm:flex-row sm:items-center"
        >
            <p class="flex items-center gap-2 text-muted-foreground">
                <Phone class="size-4" />
                Public contact details: 0705 407 130 ·
                bookings@djpatiz.com
            </p>
            <Link
                href="/contact"
                target="_blank"
                class="text-xs font-medium text-primary hover:underline"
            >
                Preview contact page
            </Link>
        </div>
    </div>
</template>
