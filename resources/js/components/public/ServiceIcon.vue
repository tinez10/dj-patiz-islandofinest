<script setup lang="ts">
import {
    Building2,
    Disc3,
    HeartHandshake,
    Lightbulb,
    Mic2,
    Radio,
    type LucideIcon,
} from '@lucide/vue';
import { computed } from 'vue';

const props = defineProps<{
    icon: string;
}>();

const icons: Record<string, LucideIcon> = {
    disc: Disc3,
    heart: HeartHandshake,
    briefcase: Building2,
    mic: Mic2,
    light: Lightbulb,
    radio: Radio,
};

const component = computed(() => icons[props.icon] ?? Disc3);
</script>

<template>
    <component :is="component" />
</template>
