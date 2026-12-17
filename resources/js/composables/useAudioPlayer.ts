import { reactive } from 'vue';

export type PlayerTrack = {
    id: number;
    title: string;
    genre: string;
    media_url: string | null;
    cover_image: string | null;
    duration: string | null;
};

const state = reactive({
    track: null as PlayerTrack | null,
    playing: false,
    progress: 0,
    duration: 0,
});

let audio: HTMLAudioElement | null = null;

function ensureAudio(): HTMLAudioElement {
    if (!audio) {
        audio = new Audio();
        audio.preload = 'metadata';

        audio.addEventListener('timeupdate', () => {
            state.progress = audio?.currentTime ?? 0;
        });

        audio.addEventListener('loadedmetadata', () => {
            state.duration = Number.isFinite(audio?.duration) ? (audio?.duration ?? 0) : 0;
        });

        audio.addEventListener('ended', () => {
            state.playing = false;
        });

        audio.addEventListener('pause', () => {
            state.playing = false;
        });

        audio.addEventListener('play', () => {
            state.playing = true;
        });
    }

    return audio;
}

function play(track: PlayerTrack): void {
    const player = ensureAudio();

    if (state.track?.id !== track.id) {
        player.src = track.media_url ?? '';
        state.track = track;
        state.progress = 0;
        state.duration = 0;
    }

    void player.play().catch(() => {
        state.playing = false;
    });
}

function toggle(): void {
    const player = ensureAudio();

    if (!state.track) {
        return;
    }

    if (player.paused) {
        void player.play().catch(() => {
            state.playing = false;
        });
    } else {
        player.pause();
    }
}

function playTrack(track: PlayerTrack): void {
    if (!track.media_url) {
        return;
    }

    if (state.track?.id === track.id) {
        toggle();

        return;
    }

    play(track);
}

function seek(seconds: number): void {
    if (!audio) {
        return;
    }

    audio.currentTime = seconds;
    state.progress = seconds;
}

function close(): void {
    audio?.pause();

    if (audio) {
        audio.currentTime = 0;
    }

    state.track = null;
    state.playing = false;
    state.progress = 0;
    state.duration = 0;
}

function isPlaying(id: number): boolean {
    return state.track?.id === id && state.playing;
}

export function useAudioPlayer() {
    return {
        state,
        playTrack,
        toggle,
        seek,
        close,
        isPlaying,
    };
}
