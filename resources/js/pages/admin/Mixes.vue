<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import {
    Disc3,
    ExternalLink,
    Film,
    Music,
    Pencil,
    Plus,
    Star,
    Trash2,
    X,
} from '@lucide/vue';
import { computed, onBeforeUnmount, ref } from 'vue';
import AdminPagination from '@/components/AdminPagination.vue';
import InputError from '@/components/InputError.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { formatCount, formatDate } from '@/lib/format';
import type { Mix, Paginated } from '@/types/models';

const props = defineProps<{
    mixes: Paginated<Mix>;
    genres: string[];
    currentYear: number;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Mixes & Videos', href: '/admin/mixes' },
        ],
    },
});

const inputClass =
    'mt-1.5 h-9 w-full rounded-md border bg-background px-3 text-sm shadow-xs focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] focus-visible:outline-none';

const textareaClass =
    'mt-1.5 w-full resize-none rounded-md border bg-background px-3 py-2 text-sm shadow-xs focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] focus-visible:outline-none';

const fileInputClass =
    'block w-full text-xs text-muted-foreground file:mr-3 file:rounded-md file:border file:bg-background file:px-3 file:py-1.5 file:text-xs file:font-medium hover:file:bg-accent';

const editingId = ref<number | null>(null);
const coverPreview = ref<string | null>(null);

const form = useForm<{
    title: string;
    type: 'audio' | 'video';
    genre: string;
    year: number;
    description: string;
    media_url: string;
    duration: string;
    plays_count: string;
    is_featured: boolean;
    released_at: string;
    cover: File | null;
    remove_cover: boolean;
}>({
    title: '',
    type: 'video',
    genre: '',
    year: props.currentYear,
    description: '',
    media_url: '',
    duration: '',
    plays_count: '',
    is_featured: false,
    released_at: new Date().toISOString().slice(0, 10),
    cover: null,
    remove_cover: false,
});

const editing = computed(
    () => props.mixes.data.find((mix) => mix.id === editingId.value) ?? null,
);

function clearPreview(): void {
    if (coverPreview.value) {
        URL.revokeObjectURL(coverPreview.value);
        coverPreview.value = null;
    }
}

function onCoverChange(event: Event): void {
    const file = (event.target as HTMLInputElement).files?.[0] ?? null;

    clearPreview();
    form.cover = file;
    form.remove_cover = false;

    if (file) {
        coverPreview.value = URL.createObjectURL(file);
    }
}

function resetForm(): void {
    editingId.value = null;
    form.reset();
    form.clearErrors();
    clearPreview();
}

function edit(mix: Mix): void {
    editingId.value = mix.id;
    form.title = mix.title;
    form.type = mix.type;
    form.genre = mix.genre;
    form.year = mix.year;
    form.description = mix.description ?? '';
    form.media_url = mix.media_url ?? '';
    form.duration = mix.duration ?? '';
    form.plays_count = mix.plays_count ? String(mix.plays_count) : '';
    form.is_featured = mix.is_featured;
    form.released_at = mix.released_at.slice(0, 10);
    form.cover = null;
    form.remove_cover = false;
    form.clearErrors();
    clearPreview();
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
            `/admin/mixes/${editingId.value}`,
            options,
        );
    } else {
        form.post('/admin/mixes', options);
    }
}

function destroy(mix: Mix): void {
    if (!confirm(`Delete "${mix.title}"? This cannot be undone.`)) {
        return;
    }

    router.delete(`/admin/mixes/${mix.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            if (editingId.value === mix.id) {
                resetForm();
            }
        },
    });
}

onBeforeUnmount(clearPreview);
</script>

<template>
    <Head title="Mixes & Videos" />

    <div class="flex h-full flex-1 flex-col gap-5 overflow-x-auto p-4 md:p-6">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <p
                    class="text-xs font-medium tracking-[0.24em] text-muted-foreground uppercase"
                >
                    Catalogue
                </p>
                <h1 class="mt-1 text-2xl font-semibold tracking-tight md:text-3xl">
                    Mixes &amp; Videos
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Upload covers and add the links shown on the mixes and video
                    pages.
                </p>
            </div>
            <div class="flex gap-2">
                <Button as-child variant="outline" size="sm">
                    <Link href="/videos" target="_blank">Video page</Link>
                </Button>
                <Button as-child variant="outline" size="sm">
                    <Link href="/mixes" target="_blank">Mixes page</Link>
                </Button>
                <Button
                    v-if="editingId"
                    variant="outline"
                    size="sm"
                    @click="resetForm"
                >
                    <Plus class="size-3.5" />
                    New
                </Button>
            </div>
        </div>

        <div class="grid gap-5 xl:grid-cols-[0.92fr_1.08fr]">
            <Card class="h-fit xl:sticky xl:top-4">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-base">
                        <Pencil v-if="editingId" class="size-4" />
                        <Plus v-else class="size-4" />
                        {{ editingId ? 'Edit release' : 'Add a mix or video' }}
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
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label for="mix-type" class="text-xs font-medium"
                                    >Type</label
                                >
                                <select
                                    id="mix-type"
                                    v-model="form.type"
                                    :class="inputClass"
                                >
                                    <option value="video">Video</option>
                                    <option value="audio">Audio mix</option>
                                </select>
                                <InputError
                                    :message="form.errors.type"
                                    class="mt-1"
                                />
                            </div>
                            <div>
                                <label for="mix-genre" class="text-xs font-medium"
                                    >Genre</label
                                >
                                <input
                                    id="mix-genre"
                                    v-model="form.genre"
                                    type="text"
                                    required
                                    list="mix-genres"
                                    placeholder="Roots Reggae"
                                    :class="inputClass"
                                />
                                <datalist id="mix-genres">
                                    <option
                                        v-for="genre in genres"
                                        :key="genre"
                                        :value="genre"
                                    />
                                </datalist>
                                <InputError
                                    :message="form.errors.genre"
                                    class="mt-1"
                                />
                            </div>
                        </div>

                        <div>
                            <label for="mix-title" class="text-xs font-medium"
                                >Title</label
                            >
                            <input
                                id="mix-title"
                                v-model="form.title"
                                type="text"
                                required
                                placeholder="Rooftop Roots Session"
                                :class="inputClass"
                            />
                            <InputError :message="form.errors.title" class="mt-1" />
                        </div>

                        <div class="grid gap-3 sm:grid-cols-3">
                            <div>
                                <label for="mix-year" class="text-xs font-medium"
                                    >Year</label
                                >
                                <input
                                    id="mix-year"
                                    v-model.number="form.year"
                                    type="number"
                                    min="1950"
                                    max="2100"
                                    required
                                    :class="inputClass"
                                />
                                <InputError
                                    :message="form.errors.year"
                                    class="mt-1"
                                />
                            </div>
                            <div>
                                <label
                                    for="mix-released"
                                    class="text-xs font-medium"
                                    >Released</label
                                >
                                <input
                                    id="mix-released"
                                    v-model="form.released_at"
                                    type="date"
                                    required
                                    :class="inputClass"
                                />
                                <InputError
                                    :message="form.errors.released_at"
                                    class="mt-1"
                                />
                            </div>
                            <div>
                                <label
                                    for="mix-duration"
                                    class="text-xs font-medium"
                                    >Duration</label
                                >
                                <input
                                    id="mix-duration"
                                    v-model="form.duration"
                                    type="text"
                                    placeholder="1:24:30"
                                    :class="inputClass"
                                />
                                <InputError
                                    :message="form.errors.duration"
                                    class="mt-1"
                                />
                            </div>
                        </div>

                        <div>
                            <label for="mix-url" class="text-xs font-medium">
                                {{ form.type === 'video' ? 'Video link' : 'Audio link' }}
                            </label>
                            <input
                                id="mix-url"
                                v-model="form.media_url"
                                type="text"
                                :placeholder="
                                    form.type === 'video'
                                        ? 'https://youtube.com/watch?v=…'
                                        : 'https://example.com/mix.mp3'
                                "
                                :class="inputClass"
                            />
                            <InputError
                                :message="form.errors.media_url"
                                class="mt-1"
                            />
                        </div>

                        <div>
                            <label for="mix-description" class="text-xs font-medium"
                                >Description</label
                            >
                            <textarea
                                id="mix-description"
                                v-model="form.description"
                                rows="3"
                                placeholder="What is this set about?"
                                :class="textareaClass"
                            />
                            <InputError
                                :message="form.errors.description"
                                class="mt-1"
                            />
                        </div>

                        <div>
                            <label for="mix-cover" class="text-xs font-medium"
                                >Cover image</label
                            >
                            <div class="mt-1.5 flex items-center gap-3">
                                <div
                                    class="relative h-20 w-20 shrink-0 overflow-hidden rounded-md border bg-muted"
                                >
                                    <img
                                        v-if="coverPreview || editing?.cover_image"
                                        :src="
                                            coverPreview ??
                                            editing?.cover_image ??
                                            ''
                                        "
                                        alt=""
                                        class="h-full w-full object-cover"
                                    />
                                    <div
                                        v-else
                                        class="flex h-full items-center justify-center text-muted-foreground"
                                    >
                                        <Disc3 class="size-6" />
                                    </div>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <input
                                        id="mix-cover"
                                        type="file"
                                        accept="image/jpeg,image/png,image/webp"
                                        :class="fileInputClass"
                                        @change="onCoverChange"
                                    />
                                    <label
                                        v-if="editing?.cover_image || form.cover"
                                        class="mt-2 flex items-center gap-2 text-[11px] text-muted-foreground"
                                    >
                                        <input
                                            v-model="form.remove_cover"
                                            type="checkbox"
                                            class="size-3.5 rounded border accent-primary"
                                        />
                                        Remove the current cover
                                    </label>
                                </div>
                            </div>
                            <InputError
                                :message="form.errors.cover"
                                class="mt-1"
                            />
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label for="mix-views" class="text-xs font-medium"
                                    >Views / plays</label
                                >
                                <input
                                    id="mix-views"
                                    v-model="form.plays_count"
                                    type="number"
                                    min="0"
                                    placeholder="0"
                                    :class="inputClass"
                                />
                                <InputError
                                    :message="form.errors.plays_count"
                                    class="mt-1"
                                />
                            </div>
                            <label
                                class="mt-6 flex cursor-pointer items-center gap-2.5 rounded-md border px-3 py-2"
                            >
                                <input
                                    v-model="form.is_featured"
                                    type="checkbox"
                                    class="size-4 rounded border accent-primary"
                                />
                                <span class="text-sm">Feature on homepage</span>
                            </label>
                        </div>

                        <div class="flex items-center gap-2 pt-1">
                            <Button type="submit" :disabled="form.processing">
                                {{
                                    form.processing
                                        ? 'Saving…'
                                        : editingId
                                          ? 'Save changes'
                                          : 'Add release'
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
                    v-if="!mixes.data.length"
                    class="flex flex-col items-center gap-2 rounded-lg border border-dashed px-6 py-16 text-center"
                >
                    <Disc3 class="size-7 text-muted-foreground" />
                    <p class="text-sm font-medium">Nothing published yet</p>
                    <p class="max-w-xs text-xs text-muted-foreground">
                        Add a video or audio mix and it will show up on the public
                        site.
                    </p>
                </div>

                <article
                    v-for="mix in mixes.data"
                    :key="mix.id"
                    class="flex gap-4 rounded-lg border bg-card p-4 transition-colors"
                    :class="
                        editingId === mix.id
                            ? 'border-primary/60 ring-1 ring-primary/20'
                            : ''
                    "
                >
                    <div
                        class="relative hidden h-24 w-24 shrink-0 overflow-hidden rounded-md bg-muted sm:block"
                    >
                        <img
                            v-if="mix.cover_image"
                            :src="mix.cover_image"
                            :alt="mix.title"
                            class="h-full w-full object-cover"
                        />
                        <div
                            v-else
                            class="flex h-full items-center justify-center text-muted-foreground"
                        >
                            <Disc3 class="size-7" />
                        </div>
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="truncate text-sm font-semibold">
                                {{ mix.title }}
                            </h2>
                            <Badge variant="outline" class="gap-1">
                                <Film v-if="mix.type === 'video'" class="size-3" />
                                <Music v-else class="size-3" />
                                {{ mix.type === 'video' ? 'Video' : 'Audio' }}
                            </Badge>
                            <Badge
                                v-if="mix.is_featured"
                                variant="secondary"
                                class="gap-1"
                            >
                                <Star class="size-3" />
                                Featured
                            </Badge>
                        </div>
                        <div
                            class="mt-1.5 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-muted-foreground"
                        >
                            <span>{{ mix.genre }}</span>
                            <span>{{ mix.year }}</span>
                            <span v-if="mix.duration">{{ mix.duration }}</span>
                            <span>{{ formatCount(mix.plays_count) }} plays</span>
                            <span>Released {{ formatDate(mix.released_at) }}</span>
                        </div>
                        <p
                            v-if="mix.description"
                            class="mt-2 line-clamp-2 text-xs leading-relaxed text-muted-foreground"
                        >
                            {{ mix.description }}
                        </p>

                        <div class="mt-3 flex flex-wrap items-center gap-1.5">
                            <Button
                                variant="outline"
                                size="sm"
                                class="h-7 gap-1 text-xs"
                                @click="edit(mix)"
                            >
                                <Pencil class="size-3" />
                                Edit
                            </Button>
                            <Button
                                v-if="mix.media_url"
                                as-child
                                variant="ghost"
                                size="sm"
                                class="h-7 gap-1 text-xs"
                            >
                                <a
                                    :href="mix.media_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    <ExternalLink class="size-3" />
                                    Open
                                </a>
                            </Button>
                            <Button
                                variant="ghost"
                                size="sm"
                                class="h-7 gap-1 text-xs text-muted-foreground hover:text-destructive"
                                @click="destroy(mix)"
                            >
                                <Trash2 class="size-3" />
                                Delete
                            </Button>
                        </div>
                    </div>
                </article>

                <AdminPagination :paginator="mixes" />
            </div>
        </div>
    </div>
</template>
