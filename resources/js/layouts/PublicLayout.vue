<script setup lang="ts">
import SiteFooter from '@/components/public/SiteFooter.vue';
import SiteHeader from '@/components/public/SiteHeader.vue';
import PlayerBar from '@/components/public/PlayerBar.vue';
import { Toaster } from '@/components/ui/sonner';
</script>

<template>
    <div class="min-h-screen bg-ink-950 font-sans text-cream antialiased">
        <SiteHeader />
        <main>
            <slot />
        </main>
        <SiteFooter />
        <PlayerBar />
        <Toaster position="top-center" rich-colors />
    </div>
</template>
