<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { Paginated } from '@/types/models';

defineProps<{
    paginator: Paginated<unknown>;
}>();
</script>

<template>
    <div
        v-if="paginator.last_page > 1"
        class="flex flex-col items-center justify-between gap-4 border-t border-border px-1 pt-4 sm:flex-row"
    >
        <p class="text-xs text-muted-foreground">
            Showing
            <span class="font-medium text-foreground">{{ paginator.from ?? 0 }}</span>
            –
            <span class="font-medium text-foreground">{{ paginator.to ?? 0 }}</span>
            of
            <span class="font-medium text-foreground">{{ paginator.total }}</span>
        </p>

        <div class="flex flex-wrap items-center gap-1">
            <template v-for="link in paginator.links" :key="link.label">
                <Link
                    v-if="link.url"
                    :href="link.url"
                    preserve-scroll
                    preserve-state
                    class="inline-flex h-8 min-w-8 items-center justify-center rounded-md border px-2 text-xs font-medium transition-colors"
                    :class="
                        link.active
                            ? 'border-primary bg-primary text-primary-foreground'
                            : 'border-border bg-card text-muted-foreground hover:bg-accent hover:text-accent-foreground'
                    "
                    v-html="link.label"
                />
                <span
                    v-else
                    class="inline-flex h-8 min-w-8 cursor-not-allowed items-center justify-center rounded-md border border-border/50 px-2 text-xs text-muted-foreground/40"
                    v-html="link.label"
                />
            </template>
        </div>
    </div>
</template>
