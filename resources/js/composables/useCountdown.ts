import { computed, onBeforeUnmount, onMounted, ref } from 'vue';

export function useCountdown(target: string | Date) {
    const targetDate = new Date(target).getTime();
    const now = ref(Date.now());
    let timer: ReturnType<typeof setInterval> | null = null;

    onMounted(() => {
        timer = setInterval(() => {
            now.value = Date.now();
        }, 1000);
    });

    onBeforeUnmount(() => {
        if (timer) {
            clearInterval(timer);
        }
    });

    const diff = computed(() => Math.max(0, targetDate - now.value));

    const days = computed(() => Math.floor(diff.value / 86_400_000));
    const hours = computed(() => Math.floor((diff.value % 86_400_000) / 3_600_000));
    const minutes = computed(() => Math.floor((diff.value % 3_600_000) / 60_000));
    const seconds = computed(() => Math.floor((diff.value % 60_000) / 1000));
    const isPast = computed(() => diff.value <= 0);

    return { days, hours, minutes, seconds, isPast };
}
