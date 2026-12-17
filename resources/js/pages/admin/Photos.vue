<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import {
    Check,
    ImagePlus,
    Images,
    Pencil,
    RotateCcw,
    Star,
    Trash2,
    Upload,
    X,
} from '@lucide/vue';
import { computed, onBeforeUnmount, ref } from 'vue';
import AdminPagination from '@/components/AdminPagination.vue';
import InputError from '@/components/InputError.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import type { GalleryImage, Paginated, SiteImageSlot } from '@/types/models';

const props = defineProps<{
    photos: Paginated<GalleryImage>;
    categories: string[];
    slots: SiteImageSlot[];
    defaultSortOrder: number;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Photos', href: '/admin/photos' },
        ],
    },
});

const inputClass =
    'mt-1.5 h-9 w-full rounded-md border bg-background px-3 text-sm shadow-xs focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] focus-visible:outline-none';

const fileInputClass =
    'block w-full text-xs text-muted-foreground file:mr-3 file:rounded-md file:border file:bg-background file:px-3 file:py-1.5 file:text-xs file:font-medium hover:file:bg-accent';

/**
 * Upload form
 */
const uploadForm = useForm<{
    photos: File[];
    category: string;
    credit: string;
    is_featured: boolean;
}>({
    photos: [],
    category: props.categories[0] ?? 'Live Sets',
    credit: '',
    is_featured: false,
});

const fileInput = ref<HTMLInputElement | null>(null);
const previews = ref<string[]>([]);
const isDragging = ref(false);

const hasFiles = computed(() => uploadForm.photos.length > 0);

function revokePreviews(): void {
    previews.value.forEach((url) => URL.revokeObjectURL(url));
    previews.value = [];
}

function setFiles(files: FileList | File[] | null): void {
    const images = Array.from(files ?? [])
        .filter((file) => file.type.startsWith('image/'))
        .slice(0, 12);

    revokePreviews();
    uploadForm.photos = images;
    previews.value = images.map((file) => URL.createObjectURL(file));
    uploadForm.clearErrors();
}

function onFileChange(event: Event): void {
    setFiles((event.target as HTMLInputElement).files);
}

function onDrop(event: DragEvent): void {
    isDragging.value = false;
    setFiles(event.dataTransfer?.files ?? null);
}

function clearFiles(): void {
    uploadForm.photos = [];
    revokePreviews();

    if (fileInput.value) {
        fileInput.value.value = '';
    }
}

function submitUpload(): void {
    if (!hasFiles.value) {
        fileInput.value?.click();

        return;
    }

    uploadForm.post('/admin/photos', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            clearFiles();
            uploadForm.reset('credit');
            uploadForm.is_featured = false;
        },
    });
}

/**
 * Edit form
 */
const editing = ref<GalleryImage | null>(null);
const replacementPreview = ref<string | null>(null);

const editForm = useForm<{
    title: string;
    category: string;
    credit: string;
    is_featured: boolean;
    sort_order: number;
    photo: File | null;
}>({
    title: '',
    category: '',
    credit: '',
    is_featured: false,
    sort_order: props.defaultSortOrder,
    photo: null,
});

function clearReplacement(): void {
    if (replacementPreview.value) {
        URL.revokeObjectURL(replacementPreview.value);
        replacementPreview.value = null;
    }
}

function edit(photo: GalleryImage): void {
    editing.value = photo;
    editForm.title = photo.title;
    editForm.category = photo.category;
    editForm.credit = photo.credit ?? '';
    editForm.is_featured = photo.is_featured;
    editForm.sort_order = photo.sort_order;
    editForm.photo = null;
    editForm.clearErrors();
    clearReplacement();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function onReplacementChange(event: Event): void {
    const file = (event.target as HTMLInputElement).files?.[0] ?? null;

    clearReplacement();
    editForm.photo = file;

    if (file) {
        replacementPreview.value = URL.createObjectURL(file);
    }
}

function cancelEdit(): void {
    editing.value = null;
    editForm.reset();
    editForm.clearErrors();
    clearReplacement();
}

function submitEdit(): void {
    if (!editing.value) {
        return;
    }

    editForm
        .transform((data) => ({ ...data, _method: 'patch' }))
        .post(`/admin/photos/${editing.value.id}`, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => cancelEdit(),
        });
}

function destroy(photo: GalleryImage): void {
    if (!confirm(`Delete "${photo.title}" from the gallery?`)) {
        return;
    }

    router.delete(`/admin/photos/${photo.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            if (editing.value?.id === photo.id) {
                cancelEdit();
            }
        },
    });
}

/**
 * Fixed site photo slots
 */
const slotForm = useForm<{ photo: File | null }>({ photo: null });
const pendingSlot = ref<SiteImageSlot | null>(null);
const slotInput = ref<HTMLInputElement | null>(null);

function chooseSlot(slot: SiteImageSlot): void {
    pendingSlot.value = slot;
    slotInput.value?.click();
}

function onSlotFile(event: Event): void {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0] ?? null;
    const slot = pendingSlot.value;

    input.value = '';

    if (!file || !slot) {
        return;
    }

    slotForm.photo = file;
    slotForm.post(`/admin/photos/slots/${slot.key}`, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            slotForm.reset();
            pendingSlot.value = null;
        },
    });
}

function resetSlot(slot: SiteImageSlot): void {
    if (!slot.is_custom) {
        return;
    }

    if (!confirm(`Reset "${slot.label}" to the default photo?`)) {
        return;
    }

    router.delete(`/admin/photos/slots/${slot.key}`, { preserveScroll: true });
}

onBeforeUnmount(() => {
    revokePreviews();
    clearReplacement();
});
</script>

<template>
    <Head title="Photos" />

    <div class="flex h-full flex-1 flex-col gap-5 overflow-x-auto p-4 md:p-6">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <p
                    class="text-xs font-medium tracking-[0.24em] text-muted-foreground uppercase"
                >
                    Media library
                </p>
                <h1 class="mt-1 text-2xl font-semibold tracking-tight md:text-3xl">
                    Photos
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Upload your own shots, swap the portrait slots, and retire the
                    placeholders.
                </p>
            </div>
            <Button as-child variant="outline" size="sm">
                <Link href="/gallery" target="_blank">Public gallery</Link>
            </Button>
        </div>

        <!-- Fixed slots -->
        <section>
            <div class="flex flex-wrap items-end justify-between gap-2">
                <h2 class="text-sm font-semibold">Site photos</h2>
                <p class="text-xs text-muted-foreground">
                    The portrait and background images used across the public site.
                </p>
            </div>

            <div class="mt-3 grid gap-4 md:grid-cols-3">
                <Card
                    v-for="slot in slots"
                    :key="slot.key"
                    class="gap-0 overflow-hidden py-0"
                >
                    <div class="relative aspect-[4/3] overflow-hidden bg-muted">
                        <img
                            :src="slot.path"
                            :alt="slot.label"
                            class="h-full w-full object-cover"
                        />
                        <Badge
                            v-if="slot.is_custom"
                            variant="secondary"
                            class="absolute top-2.5 left-2.5 gap-1"
                        >
                            <Check class="size-3" />
                            Your photo
                        </Badge>
                    </div>
                    <CardContent class="space-y-3 p-4">
                        <div>
                            <p class="text-sm font-medium">{{ slot.label }}</p>
                            <p class="mt-0.5 text-xs text-muted-foreground">
                                {{ slot.hint }}
                            </p>
                        </div>
                        <div class="flex flex-wrap gap-1.5">
                            <Button
                                size="sm"
                                variant="outline"
                                class="h-8 gap-1.5 text-xs"
                                :disabled="slotForm.processing"
                                @click="chooseSlot(slot)"
                            >
                                <Upload class="size-3.5" />
                                Replace
                            </Button>
                            <Button
                                v-if="slot.is_custom"
                                size="sm"
                                variant="ghost"
                                class="h-8 gap-1.5 text-xs text-muted-foreground hover:text-destructive"
                                :disabled="slotForm.processing"
                                @click="resetSlot(slot)"
                            >
                                <RotateCcw class="size-3.5" />
                                Default
                            </Button>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <input
                ref="slotInput"
                type="file"
                accept="image/jpeg,image/png,image/webp"
                class="hidden"
                @change="onSlotFile"
            />
            <InputError :message="slotForm.errors.photo" class="mt-2" />
            <p v-if="slotForm.processing" class="mt-2 text-xs text-muted-foreground">
                Uploading photo…
            </p>
        </section>

        <div class="grid gap-5 xl:grid-cols-[0.92fr_1.08fr]">
            <div class="space-y-5">
                <!-- Upload -->
                <Card class="h-fit xl:sticky xl:top-4">
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2 text-base">
                            <ImagePlus class="size-4" />
                            Add photos
                        </CardTitle>
                        <p class="text-xs text-muted-foreground">
                            Drop up to 12 images at once. JPG, PNG or WebP, up to
                            10 MB each.
                        </p>
                    </CardHeader>
                    <CardContent>
                        <form class="space-y-4" @submit.prevent="submitUpload">
                            <label
                                for="photo-files"
                                class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-lg border border-dashed px-4 py-8 text-center transition-colors"
                                :class="
                                    isDragging
                                        ? 'border-primary bg-primary/5'
                                        : 'hover:border-primary/50 hover:bg-muted/40'
                                "
                                @dragover.prevent="isDragging = true"
                                @dragleave.prevent="isDragging = false"
                                @drop.prevent="onDrop"
                            >
                                <Upload class="size-5 text-muted-foreground" />
                                <span class="text-sm font-medium">
                                    Drop photos here or click to browse
                                </span>
                                <span class="text-xs text-muted-foreground">
                                    You can select several at once
                                </span>
                            </label>
                            <input
                                id="photo-files"
                                ref="fileInput"
                                type="file"
                                accept="image/jpeg,image/png,image/webp"
                                multiple
                                class="hidden"
                                @change="onFileChange"
                            />

                            <div
                                v-if="previews.length"
                                class="grid grid-cols-4 gap-2"
                            >
                                <div
                                    v-for="preview in previews"
                                    :key="preview"
                                    class="relative aspect-square overflow-hidden rounded-md border bg-muted"
                                >
                                    <img
                                        :src="preview"
                                        alt=""
                                        class="h-full w-full object-cover"
                                    />
                                </div>
                            </div>

                            <div class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label
                                        for="photo-category"
                                        class="text-xs font-medium"
                                        >Category</label
                                    >
                                    <input
                                        id="photo-category"
                                        v-model="uploadForm.category"
                                        list="photo-categories"
                                        type="text"
                                        required
                                        placeholder="Live Sets"
                                        :class="inputClass"
                                    />
                                    <datalist id="photo-categories">
                                        <option
                                            v-for="category in categories"
                                            :key="category"
                                            :value="category"
                                        />
                                    </datalist>
                                    <InputError
                                        :message="uploadForm.errors.category"
                                        class="mt-1"
                                    />
                                </div>
                                <div>
                                    <label
                                        for="photo-credit"
                                        class="text-xs font-medium"
                                        >Photo credit
                                        <span class="text-muted-foreground"
                                            >(optional)</span
                                        ></label
                                    >
                                    <input
                                        id="photo-credit"
                                        v-model="uploadForm.credit"
                                        type="text"
                                        placeholder="Shot by…"
                                        :class="inputClass"
                                    />
                                    <InputError
                                        :message="uploadForm.errors.credit"
                                        class="mt-1"
                                    />
                                </div>
                            </div>

                            <label
                                class="flex cursor-pointer items-center gap-2.5 rounded-md border px-3 py-2.5"
                            >
                                <input
                                    v-model="uploadForm.is_featured"
                                    type="checkbox"
                                    class="size-4 rounded border accent-primary"
                                />
                                <span class="text-sm">Feature these photos</span>
                            </label>

                            <InputError :message="uploadForm.errors.photos" />
                            <InputError :message="uploadForm.errors['photos.0']" />

                            <Button type="submit" :disabled="uploadForm.processing">
                                {{
                                    uploadForm.processing
                                        ? 'Uploading…'
                                        : hasFiles
                                          ? `Upload ${uploadForm.photos.length} photo${uploadForm.photos.length === 1 ? '' : 's'}`
                                          : 'Choose photos'
                                }}
                            </Button>
                        </form>
                    </CardContent>
                </Card>

                <!-- Edit -->
                <Card v-if="editing" class="h-fit">
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2 text-base">
                            <Pencil class="size-4" />
                            Edit photo
                        </CardTitle>
                        <p class="truncate text-xs text-muted-foreground">
                            {{ editing.title }}
                        </p>
                    </CardHeader>
                    <CardContent>
                        <form class="space-y-4" @submit.prevent="submitEdit">
                            <div class="flex gap-3">
                                <div
                                    class="size-24 shrink-0 overflow-hidden rounded-md border bg-muted"
                                >
                                    <img
                                        :src="replacementPreview ?? editing.image_path"
                                        alt=""
                                        class="h-full w-full object-cover"
                                    />
                                </div>
                                <div class="min-w-0 flex-1">
                                    <label
                                        for="replace-photo"
                                        class="text-xs font-medium"
                                        >Replace image</label
                                    >
                                    <input
                                        id="replace-photo"
                                        type="file"
                                        accept="image/jpeg,image/png,image/webp"
                                        :class="[fileInputClass, 'mt-1.5']"
                                        @change="onReplacementChange"
                                    />
                                    <p
                                        v-if="editForm.photo"
                                        class="mt-1 truncate text-[11px] text-muted-foreground"
                                    >
                                        {{ editForm.photo.name }}
                                    </p>
                                    <InputError
                                        :message="editForm.errors.photo"
                                        class="mt-1"
                                    />
                                </div>
                            </div>

                            <div>
                                <label
                                    for="edit-title"
                                    class="text-xs font-medium"
                                    >Title</label
                                >
                                <input
                                    id="edit-title"
                                    v-model="editForm.title"
                                    type="text"
                                    required
                                    :class="inputClass"
                                />
                                <InputError
                                    :message="editForm.errors.title"
                                    class="mt-1"
                                />
                            </div>

                            <div class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label
                                        for="edit-category"
                                        class="text-xs font-medium"
                                        >Category</label
                                    >
                                    <input
                                        id="edit-category"
                                        v-model="editForm.category"
                                        list="photo-categories"
                                        type="text"
                                        required
                                        :class="inputClass"
                                    />
                                    <InputError
                                        :message="editForm.errors.category"
                                        class="mt-1"
                                    />
                                </div>
                                <div>
                                    <label
                                        for="edit-credit"
                                        class="text-xs font-medium"
                                        >Photo credit</label
                                    >
                                    <input
                                        id="edit-credit"
                                        v-model="editForm.credit"
                                        type="text"
                                        :class="inputClass"
                                    />
                                    <InputError
                                        :message="editForm.errors.credit"
                                        class="mt-1"
                                    />
                                </div>
                            </div>

                            <div class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label
                                        for="edit-order"
                                        class="text-xs font-medium"
                                        >Sort order</label
                                    >
                                    <input
                                        id="edit-order"
                                        v-model.number="editForm.sort_order"
                                        type="number"
                                        min="0"
                                        max="9999"
                                        :class="inputClass"
                                    />
                                    <p class="mt-1 text-[11px] text-muted-foreground">
                                        Lower numbers show first on the site.
                                    </p>
                                    <InputError
                                        :message="editForm.errors.sort_order"
                                        class="mt-1"
                                    />
                                </div>
                                <label
                                    class="mt-5 flex h-9 cursor-pointer items-center gap-2.5 rounded-md border px-3"
                                >
                                    <input
                                        v-model="editForm.is_featured"
                                        type="checkbox"
                                        class="size-4 rounded border accent-primary"
                                    />
                                    <span class="text-sm">Featured</span>
                                </label>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 pt-1">
                                <Button type="submit" :disabled="editForm.processing">
                                    {{ editForm.processing ? 'Saving…' : 'Save changes' }}
                                </Button>
                                <Button
                                    type="button"
                                    variant="ghost"
                                    class="text-muted-foreground hover:text-destructive"
                                    @click="destroy(editing)"
                                >
                                    <Trash2 class="size-4" />
                                    Delete
                                </Button>
                                <Button type="button" variant="ghost" @click="cancelEdit">
                                    <X class="size-4" />
                                    Cancel
                                </Button>
                            </div>
                        </form>
                    </CardContent>
                </Card>
            </div>

            <!-- Gallery -->
            <div class="space-y-3">
                <div class="flex items-end justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-semibold">Gallery</h2>
                        <p class="text-xs text-muted-foreground">
                            {{ photos.total }} photo{{ photos.total === 1 ? '' : 's' }}
                            · click one to edit it
                        </p>
                    </div>
                </div>

                <div
                    v-if="photos.data.length"
                    class="grid grid-cols-2 gap-3 sm:grid-cols-3 2xl:grid-cols-4"
                >
                    <article
                        v-for="photo in photos.data"
                        :key="photo.id"
                        class="overflow-hidden rounded-lg border bg-card transition-colors"
                        :class="
                            editing?.id === photo.id
                                ? 'border-primary/60 ring-1 ring-primary/20'
                                : 'hover:border-primary/40'
                        "
                    >
                        <button
                            type="button"
                            class="relative block aspect-square w-full overflow-hidden bg-muted"
                            :aria-label="`Edit ${photo.title}`"
                            @click="edit(photo)"
                        >
                            <img
                                :src="photo.image_path"
                                :alt="photo.title"
                                loading="lazy"
                                class="h-full w-full object-cover"
                            />
                            <Badge
                                v-if="photo.is_featured"
                                variant="secondary"
                                class="absolute top-2 left-2 gap-1"
                            >
                                <Star class="size-3" />
                                Featured
                            </Badge>
                        </button>
                        <div class="flex items-center justify-between gap-2 p-2.5">
                            <div class="min-w-0">
                                <p class="truncate text-xs font-medium">
                                    {{ photo.title }}
                                </p>
                                <p
                                    class="truncate text-[11px] text-muted-foreground"
                                >
                                    {{ photo.category }} · #{{ photo.sort_order }}
                                </p>
                            </div>
                            <div class="flex shrink-0">
                                <Button
                                    size="icon"
                                    variant="ghost"
                                    class="size-7"
                                    :aria-label="`Edit ${photo.title}`"
                                    @click="edit(photo)"
                                >
                                    <Pencil class="size-3.5" />
                                </Button>
                                <Button
                                    size="icon"
                                    variant="ghost"
                                    class="size-7 text-muted-foreground hover:text-destructive"
                                    :aria-label="`Delete ${photo.title}`"
                                    @click="destroy(photo)"
                                >
                                    <Trash2 class="size-3.5" />
                                </Button>
                            </div>
                        </div>
                    </article>
                </div>

                <div
                    v-else
                    class="flex flex-col items-center gap-2 rounded-lg border border-dashed px-6 py-16 text-center"
                >
                    <Images class="size-7 text-muted-foreground" />
                    <p class="text-sm font-medium">No photos yet</p>
                    <p class="max-w-xs text-xs text-muted-foreground">
                        Upload your first shot with the form and it will appear in
                        the public gallery.
                    </p>
                </div>

                <AdminPagination :paginator="photos" />
            </div>
        </div>
    </div>
</template>
