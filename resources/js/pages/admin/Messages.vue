<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    Check,
    Inbox,
    Mail,
    MailOpen,
    Phone,
    Trash2,
} from '@lucide/vue';
import AdminPagination from '@/components/AdminPagination.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { formatDate, formatTime } from '@/lib/format';
import type { ContactMessage, Paginated } from '@/types/models';

defineProps<{
    messages: Paginated<ContactMessage>;
    unreadCount: number;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Messages', href: '/admin/messages' },
        ],
    },
});

function toggleRead(message: ContactMessage): void {
    router.patch(`/admin/messages/${message.id}`, {}, { preserveScroll: true });
}

function destroy(message: ContactMessage): void {
    if (!confirm(`Delete the message from ${message.name}?`)) {
        return;
    }

    router.delete(`/admin/messages/${message.id}`, { preserveScroll: true });
}
</script>

<template>
    <Head title="Messages" />

    <div class="flex h-full flex-1 flex-col gap-5 overflow-x-auto p-4 md:p-6">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <p
                    class="text-xs font-medium tracking-[0.24em] text-muted-foreground uppercase"
                >
                    Inbox
                </p>
                <h1 class="mt-1 text-2xl font-semibold tracking-tight md:text-3xl">
                    Messages
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    {{ messages.total }} message{{ messages.total === 1 ? '' : 's' }}
                    · {{ unreadCount }} unread
                </p>
            </div>
            <Button as-child variant="outline" size="sm">
                <Link href="/contact" target="_blank">Open public form</Link>
            </Button>
        </div>

        <Card class="overflow-hidden py-0">
            <CardContent class="p-0">
                <div v-if="messages.data.length" class="divide-y divide-border">
                    <article
                        v-for="message in messages.data"
                        :key="message.id"
                        class="relative p-4 transition-colors md:p-5"
                        :class="!message.is_read ? 'bg-primary/[0.03]' : ''"
                    >
                        <span
                            v-if="!message.is_read"
                            class="absolute top-5 left-0 h-8 w-0.5 rounded-r bg-primary"
                            aria-hidden="true"
                        />

                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-sm font-semibold">
                                        {{ message.name }}
                                    </h2>
                                    <span
                                        v-if="!message.is_read"
                                        class="rounded-full bg-primary/10 px-2 py-0.5 text-[10px] font-semibold tracking-wide text-primary uppercase"
                                        >New</span
                                    >
                                    <span class="text-[11px] text-muted-foreground">
                                        {{ formatDate(message.created_at) }} ·
                                        {{ formatTime(message.created_at) }}
                                    </span>
                                </div>
                                <p class="mt-1 text-sm text-muted-foreground">
                                    {{ message.subject }}
                                </p>
                                <div
                                    class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs text-muted-foreground"
                                >
                                    <a
                                        :href="`mailto:${message.email}?subject=${encodeURIComponent(`Re: ${message.subject}`)}`"
                                        class="flex items-center gap-1.5 hover:text-foreground"
                                    >
                                        <Mail class="size-3.5" />
                                        {{ message.email }}
                                    </a>
                                    <a
                                        v-if="message.phone"
                                        :href="`tel:${message.phone}`"
                                        class="flex items-center gap-1.5 hover:text-foreground"
                                    >
                                        <Phone class="size-3.5" />
                                        {{ message.phone }}
                                    </a>
                                </div>
                            </div>

                            <div class="flex shrink-0 items-center gap-1">
                                <Button
                                    variant="outline"
                                    size="sm"
                                    class="h-8 gap-1.5"
                                    @click="toggleRead(message)"
                                >
                                    <MailOpen
                                        v-if="message.is_read"
                                        class="size-3.5"
                                    />
                                    <Check v-else class="size-3.5" />
                                    {{
                                        message.is_read
                                            ? 'Mark unread'
                                            : 'Mark read'
                                    }}
                                </Button>
                                <Button
                                    variant="ghost"
                                    size="icon"
                                    class="text-muted-foreground hover:text-destructive"
                                    aria-label="Delete message"
                                    @click="destroy(message)"
                                >
                                    <Trash2 class="size-4" />
                                </Button>
                            </div>
                        </div>

                        <details
                            class="group mt-3 rounded-md border bg-muted/30 px-3 py-2"
                        >
                            <summary
                                class="flex cursor-pointer list-none items-center gap-1.5 text-xs font-medium text-muted-foreground group-open:text-foreground"
                            >
                                <Inbox class="size-3.5" />
                                Read message
                            </summary>
                            <p
                                class="mt-2 text-sm leading-relaxed whitespace-pre-line text-muted-foreground"
                            >
                                {{ message.message }}
                            </p>
                            <a
                                :href="`mailto:${message.email}?subject=${encodeURIComponent(`Re: ${message.subject}`)}`"
                                class="mt-3 inline-flex items-center gap-1.5 text-xs font-medium text-primary hover:underline"
                            >
                                Reply by email
                            </a>
                        </details>
                    </article>
                </div>

                <div
                    v-else
                    class="flex flex-col items-center gap-2 px-6 py-16 text-center"
                >
                    <Inbox class="size-7 text-muted-foreground" />
                    <p class="text-sm font-medium">The inbox is empty</p>
                    <p class="max-w-sm text-xs text-muted-foreground">
                        Contact form messages will appear here as they arrive.
                    </p>
                </div>
            </CardContent>
        </Card>

        <AdminPagination :paginator="messages" />
    </div>
</template>
