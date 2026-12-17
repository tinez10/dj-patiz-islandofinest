export function formatDate(value: string | Date, options?: Intl.DateTimeFormatOptions): string {
    const date = typeof value === 'string' ? new Date(value) : value;

    return new Intl.DateTimeFormat('en-KE', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        ...options,
    }).format(date);
}

export function formatDay(value: string | Date): string {
    const date = typeof value === 'string' ? new Date(value) : value;

    return new Intl.DateTimeFormat('en-KE', { day: '2-digit' }).format(date);
}

export function formatMonth(value: string | Date): string {
    const date = typeof value === 'string' ? new Date(value) : value;

    return new Intl.DateTimeFormat('en-KE', { month: 'short' }).format(date);
}

export function formatTime(value: string | Date): string {
    const date = typeof value === 'string' ? new Date(value) : value;

    return new Intl.DateTimeFormat('en-KE', {
        hour: '2-digit',
        minute: '2-digit',
        hour12: false,
    }).format(date);
}

export function formatLongDate(value: string | Date): string {
    const date = typeof value === 'string' ? new Date(value) : value;

    return new Intl.DateTimeFormat('en-KE', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    }).format(date);
}

export function formatPrice(value: number | string | null | undefined): string {
    if (value === null || value === undefined || value === '') {
        return 'On request';
    }

    return `KSh ${new Intl.NumberFormat('en-KE', {
        maximumFractionDigits: 0,
    }).format(Number(value))}`;
}

export function formatTicket(
    value: number | string | null | undefined,
    isFree = false,
): string {
    return isFree ? 'Free entry' : formatPrice(value);
}

export function formatCount(value: number): string {
    if (value >= 1_000_000) {
        return `${(value / 1_000_000).toFixed(1)}M`;
    }

    if (value >= 1_000) {
        return `${(value / 1_000).toFixed(1)}K`;
    }

    return String(value);
}
