<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import {
    CalendarDays,
    Clock,
    Eye,
    MapPin,
    Pencil,
    Plus,
    Star,
    Ticket,
    Trash2,
    X,
} from '@lucide/vue';
import { computed, onBeforeUnmount, ref } from 'vue';
import AdminPagination from '@/components/AdminPagination.vue';
import InputError from '@/components/InputError.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { formatDate, formatTicket, formatTime } from '@/lib/format';
import type { Event, Paginated } from '@/types/models';

const props = defineProps<{
    events: Paginated<Event>;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Events', href: '/admin/events' },
        ],
    },
});

const editingId = ref<number | null>(null);
const posterPreview = ref<string | null>(null);

const form = useForm<{
    title: string;
    description: string;
    venue: string;
    city: string;
    starts_at: string;
    ends_at: string;
    poster: File | null;
    remove_poster: boolean;
    ticket_price: string;
    is_free: boolean;
    ticket_url: string;
    is_featured: boolean;
}>({
    title: '',
    description: '',
    venue: '',
    city: 'Nairobi',
    starts_at: '',
    ends_at: '',
    poster: null,
    remove_poster: false,
    ticket_price: '',
    is_free: false,
    ticket_url: '',
    is_featured: false,
});

const editing = computed(
    () => props.events.data.find((event) => event.id === editingId.value) ?? null,
);

const fileInputClass =
    'block w-full text-xs text-muted-foreground file:mr-3 file:rounded-md file:border file:bg-background file:px-3 file:py-1.5 file:text-xs file:font-medium hover:file:bg-accent';

function clearPosterPreview(): void {
    if (posterPreview.value) {
        URL.revokeObjectURL(posterPreview.value);
        posterPreview.value = null;
    }
}

function onPosterChange(event: globalThis.Event): void {
    const file = (event.target as HTMLInputElement).files?.[0] ?? null;

    clearPosterPreview();
    form.poster = file;
    form.remove_poster = false;

    if (file) {
        posterPreview.value = URL.createObjectURL(file);
    }
}

function toInput(value: string | null): string {
    if (!value) {
        return '';
    }

    const date = new Date(value);
    const pad = (n: number): string => String(n).padStart(2, '0');

    return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(
        date.getDate(),
    )}T${pad(date.getHours())}:${pad(date.getMinutes())}`;
}

function resetForm(): void {
    editingId.value = null;
    form.reset();
    form.clearErrors();
    clearPosterPreview();
}

function edit(event: Event): void {
    editingId.value = event.id;
    form.title = event.title;
    form.description = event.description;
    form.venue = event.venue;
    form.city = event.city;
    form.starts_at = toInput(event.starts_at);
    form.ends_at = toInput(event.ends_at);
    form.poster = null;
    form.remove_poster = false;
    form.ticket_price = event.ticket_price ?? '';
    form.is_free = event.is_free;
    form.ticket_url = event.ticket_url ?? '';
    form.is_featured = event.is_featured;
    form.clearErrors();
    clearPosterPreview();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function submit(): void {
    const options = {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => resetForm(),
    };

    if (editingId.value) {
        form.transform((data) => ({ ...data, _method: 'patch' })).post(
            `/admin/events/${editingId.value}`,
            options,
        );
    } else {
        form.post('/admin/events', options);
    }
}

function destroy(event: Event): void {
    if (!confirm(`Delete "${event.title}"? This cannot be undone.`)) {
        return;
    }

    router.delete(`/admin/events/${event.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            if (editingId.value === event.id) {
                resetForm();
            }
        },
    });
}

function isPast(event: Event): boolean {
    return new Date(event.starts_at).getTime() < Date.now();
}

const inputClass =
    'mt-1.5 h-9 w-full rounded-md border bg-background px-3 text-sm shadow-xs focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] focus-visible:outline-none';

onBeforeUnmount(clearPosterPreview);
</script>

<template>
    <Head title="Events" />

    <div class="flex h-full flex-1 flex-col gap-5 overflow-x-auto p-4 md:p-6">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <p
                    class="text-xs font-medium tracking-[0.24em] text-muted-foreground uppercase"
                >
                    Calendar
                </p>
                <h1 class="mt-1 text-2xl font-semibold tracking-tight md:text-3xl">
                    Events
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Add, edit and remove the dates shown on the public site.
                </p>
            </div>
            <div class="flex gap-2">
                <Button as-child variant="outline" size="sm">
                    <Link href="/events" target="_blank">Public calendar</Link>
                </Button>
                <Button
                    v-if="editingId"
                    variant="outline"
                    size="sm"
                    @click="resetForm"
                >
                    <Plus class="size-3.5" />
                    New event
                </Button>
            </div>
        </div>

        <div class="grid gap-5 xl:grid-cols-[0.92fr_1.08fr]">
            <Card class="h-fit xl:sticky xl:top-4">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-base">
                        <Pencil v-if="editingId" class="size-4" />
                        <Plus v-else class="size-4" />
                        {{ editingId ? 'Edit event' : 'Add an event' }}
                    </CardTitle>
                    <p
                        v-if="editing"
                        class="truncate text-xs text-muted-foreground"
                    >
                        Editing “{{ editing.title }}”
                    </p>
                </CardHeader>
                <CardContent>
                    <form class="space-y-4" @submit.prevent="submit">
                        <div>
                            <label for="event-title" class="text-xs font-medium"
                                >Title</label
                            >
                            <input
                                id="event-title"
                                v-model="form.title"
                                type="text"
                                required
                                placeholder="Islandoz Finest Live: Nairobi"
                                :class="inputClass"
                            />
                            <InputError :message="form.errors.title" class="mt-1" />
                        </div>

                        <div>
                            <label
                                for="event-description"
                                class="text-xs font-medium"
                                >Description</label
                            >
                            <textarea
                                id="event-description"
                                v-model="form.description"
                                rows="3"
                                required
                                placeholder="What happens on the night, who is playing, what to expect…"
                                class="mt-1.5 w-full resize-none rounded-md border bg-background px-3 py-2 text-sm shadow-xs focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] focus-visible:outline-none"
                            />
                            <InputError
                                :message="form.errors.description"
                                class="mt-1"
                            />
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label for="event-venue" class="text-xs font-medium"
                                    >Venue</label
                                >
                                <input
                                    id="event-venue"
                                    v-model="form.venue"
                                    type="text"
                                    required
                                    placeholder="The Alchemist"
                                    :class="inputClass"
                                />
                                <InputError
                                    :message="form.errors.venue"
                                    class="mt-1"
                                />
                            </div>
                            <div>
                                <label for="event-city" class="text-xs font-medium"
                                    >City</label
                                >
                                <input
                                    id="event-city"
                                    v-model="form.city"
                                    type="text"
                                    required
                                    placeholder="Westlands, Nairobi"
                                    :class="inputClass"
                                />
                                <InputError
                                    :message="form.errors.city"
                                    class="mt-1"
                                />
                            </div>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label
                                    for="event-starts"
                                    class="text-xs font-medium"
                                    >Starts at</label
                                >
                                <input
                                    id="event-starts"
                                    v-model="form.starts_at"
                                    type="datetime-local"
                                    required
                                    :class="inputClass"
                                />
                                <InputError
                                    :message="form.errors.starts_at"
                                    class="mt-1"
                                />
                            </div>
                            <div>
                                <label for="event-ends" class="text-xs font-medium"
                                    >Ends at
                                    <span class="text-muted-foreground"
                                        >(optional)</span
                                    ></label
                                >
                                <input
                                    id="event-ends"
                                    v-model="form.ends_at"
                                    type="datetime-local"
                                    :class="inputClass"
                                />
                                <InputError
                                    :message="form.errors.ends_at"
                                    class="mt-1"
                                />
                            </div>
                        </div>

                        <label
                            class="flex cursor-pointer items-center justify-between gap-3 rounded-md border px-3 py-2.5"
                        >
                            <span>
                                <span class="block text-sm font-medium"
                                    >Free entry</span
                                >
                                <span
                                    class="block text-[11px] text-muted-foreground"
                                    >Guests can attend at no charge. The ticket
                                    price is hidden.</span
                                >
                            </span>
                            <input
                                v-model="form.is_free"
                                type="checkbox"
                                class="size-4 shrink-0 rounded border accent-primary"
                            />
                        </label>

                        <div
                            v-if="!form.is_free"
                            class="grid gap-3 sm:grid-cols-2"
                        >
                            <div>
                                <label
                                    for="event-price"
                                    class="text-xs font-medium"
                                    >Ticket price (KES)</label
                                >
                                <input
                                    id="event-price"
                                    v-model="form.ticket_price"
                                    type="number"
                                    min="0"
                                    step="50"
                                    placeholder="2500"
                                    :class="inputClass"
                                />
                                <InputError
                                    :message="form.errors.ticket_price"
                                    class="mt-1"
                                />
                            </div>
                            <div>
                                <label
                                    for="event-ticket-url"
                                    class="text-xs font-medium"
                                    >Ticket URL</label
                                >
                                <input
                                    id="event-ticket-url"
                                    v-model="form.ticket_url"
                                    type="url"
                                    placeholder="https://tickets.example.com"
                                    :class="inputClass"
                                />
                                <InputError
                                    :message="form.errors.ticket_url"
                                    class="mt-1"
                                />
                            </div>
                        </div>

                        <div>
                            <span class="text-xs font-medium">Poster image</span>
                            <div class="mt-1.5 flex items-center gap-3">
                                <div
                                    class="relative h-24 w-20 shrink-0 overflow-hidden rounded-md border bg-muted"
                                >
                                    <img
                                        v-if="posterPreview || editing?.poster_image"
                                        :src="
                                            posterPreview ??
                                            editing?.poster_image ??
                                            ''
                                        "
                                        alt=""
                                        class="h-full w-full object-cover"
                                    />
                                    <div
                                        v-else
                                        class="flex h-full items-center justify-center px-1 text-center text-[10px] text-muted-foreground"
                                    >
                                        No poster
                                    </div>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <input
                                        id="event-poster"
                                        type="file"
                                        accept="image/jpeg,image/png,image/webp"
                                        :class="fileInputClass"
                                        @change="onPosterChange"
                                    />
                                    <p
                                        class="mt-1 text-[11px] text-muted-foreground"
                                    >
                                        Upload a portrait or square flyer. JPG,
                                        PNG or WebP up to 10 MB.
                                    </p>
                                    <label
                                        v-if="editing?.poster_image || form.poster"
                                        class="mt-2 flex items-center gap-2 text-[11px] text-muted-foreground"
                                    >
                                        <input
                                            v-model="form.remove_poster"
                                            type="checkbox"
                                            class="size-3.5 rounded border accent-primary"
                                        />
                                        Remove the current poster
                                    </label>
                                </div>
                            </div>
                            <InputError
                                :message="form.errors.poster"
                                class="mt-1"
                            />
                        </div>

                        <label
                            class="flex cursor-pointer items-center gap-2.5 rounded-md border px-3 py-2.5"
                        >
                            <input
                                v-model="form.is_featured"
                                type="checkbox"
                                class="size-4 rounded border accent-primary"
                            />
                            <span class="text-sm">Feature on the homepage</span>
                        </label>

                        <div class="flex items-center gap-2 pt-1">
                            <Button type="submit" :disabled="form.processing">
                                {{
                                    form.processing
                                        ? 'Saving…'
                                        : editingId
                                          ? 'Save changes'
                                          : 'Add event'
                                }}
                            </Button>
                            <Button
                                v-if="editingId"
                                type="button"
                                variant="ghost"
                                @click="resetForm"
                            >
                                <X class="size-4" />
                                Cancel
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>

            <div class="space-y-3">
                <div
                    v-if="!events.data.length"
                    class="flex flex-col items-center gap-2 rounded-lg border border-dashed px-6 py-16 text-center"
                >
                    <CalendarDays class="size-7 text-muted-foreground" />
                    <p class="text-sm font-medium">No events yet</p>
                    <p class="max-w-xs text-xs text-muted-foreground">
                        Add the first date with the form and it will appear on the
                        public calendar.
                    </p>
                </div>

                <article
                    v-for="event in events.data"
                    :key="event.id"
                    class="flex gap-4 rounded-lg border bg-card p-4 transition-colors"
                    :class="
                        editingId === event.id
                            ? 'border-primary/60 ring-1 ring-primary/20'
                            : ''
                    "
                >
                    <div
                        class="relative hidden h-24 w-24 shrink-0 overflow-hidden rounded-md bg-muted sm:block"
                    >
                        <img
                            v-if="event.poster_image"
                            :src="event.poster_image"
                            :alt="event.title"
                            class="h-full w-full object-cover"
                        />
                        <div
                            v-else
                            class="flex h-full items-center justify-center text-[10px] text-muted-foreground"
                        >
                            No poster
                        </div>
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="truncate text-sm font-semibold">
                                {{ event.title }}
                            </h2>
                            <Badge
                                v-if="event.is_featured"
                                variant="secondary"
                                class="gap-1"
                            >
                                <Star class="size-3" />
                                Featured
                            </Badge>
                            <Badge
                                v-if="isPast(event)"
                                variant="outline"
                                class="text-muted-foreground"
                                >Past</Badge
                            >
                        </div>
                        <div
                            class="mt-1.5 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-muted-foreground"
                        >
                            <span class="flex items-center gap-1.5">
                                <CalendarDays class="size-3.5" />
                                {{ formatDate(event.starts_at) }}
                            </span>
                            <span class="flex items-center gap-1.5">
                                <Clock class="size-3.5" />
                                {{ formatTime(event.starts_at) }}
                            </span>
                            <span class="flex items-center gap-1.5">
                                <MapPin class="size-3.5" />
                                {{ event.venue }}, {{ event.city }}
                            </span>
                            <span class="flex items-center gap-1.5">
                                <Ticket class="size-3.5" />
                                {{
                                    formatTicket(
                                        event.ticket_price,
                                        event.is_free,
                                    )
                                }}
                            </span>
                        </div>
                        <p
                            class="mt-2 line-clamp-2 text-xs leading-relaxed text-muted-foreground"
                        >
                            {{ event.description }}
                        </p>

                        <div class="mt-3 flex flex-wrap items-center gap-1.5">
                            <Button
                                variant="outline"
                                size="sm"
                                class="h-7 gap-1 text-xs"
                                @click="edit(event)"
                            >
                                <Pencil class="size-3" />
                                Edit
                            </Button>
                            <Button
                                as-child
                                variant="ghost"
                                size="sm"
                                class="h-7 gap-1 text-xs"
                            >
                                <Link
                                    :href="`/events/${event.slug}`"
                                    target="_blank"
                                >
                                    <Eye class="size-3" />
                                    View
                                </Link>
                            </Button>
                            <Button
                                variant="ghost"
                                size="sm"
                                class="h-7 gap-1 text-xs text-muted-foreground hover:text-destructive"
                                @click="destroy(event)"
                            >
                                <Trash2 class="size-3" />
                                Delete
                            </Button>
                        </div>
                    </div>
                </article>

                <AdminPagination :paginator="events" />
            </div>
        </div>
    </div>
</template>
