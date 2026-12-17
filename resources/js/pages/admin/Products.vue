<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { Package, Pencil, Plus, ShoppingBag, Star, Trash2, X } from '@lucide/vue';
import { computed, onBeforeUnmount, ref } from 'vue';
import AdminPagination from '@/components/AdminPagination.vue';
import InputError from '@/components/InputError.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { formatPrice } from '@/lib/format';
import type { Paginated, Product } from '@/types/models';

const props = defineProps<{
    products: Paginated<Product>;
    categories: string[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Merch', href: '/admin/products' },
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
const imagePreview = ref<string | null>(null);

const form = useForm<{
    name: string;
    description: string;
    price: string;
    category: string;
    sizes: string;
    colors: string;
    in_stock: boolean;
    is_featured: boolean;
    sort_order: string;
    image: File | null;
    remove_image: boolean;
}>({
    name: '',
    description: '',
    price: '',
    category: 'Apparel',
    sizes: '',
    colors: '',
    in_stock: true,
    is_featured: false,
    sort_order: '',
    image: null,
    remove_image: false,
});

const editing = computed(
    () => props.products.data.find((p) => p.id === editingId.value) ?? null,
);

function clearPreview(): void {
    if (imagePreview.value) {
        URL.revokeObjectURL(imagePreview.value);
        imagePreview.value = null;
    }
}

function onImageChange(event: Event): void {
    const file = (event.target as HTMLInputElement).files?.[0] ?? null;
    clearPreview();
    form.image = file;
    form.remove_image = false;
    if (file) imagePreview.value = URL.createObjectURL(file);
}

function resetForm(): void {
    editingId.value = null;
    form.reset();
    form.clearErrors();
    clearPreview();
}

function edit(product: Product): void {
    editingId.value = product.id;
    form.name = product.name;
    form.description = product.description;
    form.price = String(product.price ?? '');
    form.category = product.category;
    form.sizes = (product.sizes ?? []).join(', ');
    form.colors = (product.colors ?? []).join(', ');
    form.in_stock = product.in_stock;
    form.is_featured = product.is_featured;
    form.sort_order = String(product.sort_order ?? '');
    form.image = null;
    form.remove_image = false;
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
            `/admin/products/${editingId.value}`,
            options,
        );
    } else {
        form.post('/admin/products', options);
    }
}

function destroy(product: Product): void {
    if (!confirm(`Delete "${product.name}"? This removes it from the merch store.`)) {
        return;
    }

    router.delete(`/admin/products/${product.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            if (editingId.value === product.id) resetForm();
        },
    });
}

onBeforeUnmount(clearPreview);
</script>

<template>
    <Head title="Merch" />

    <div class="flex h-full flex-1 flex-col gap-5 overflow-x-auto p-4 md:p-6">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-medium tracking-[0.24em] text-muted-foreground uppercase">Store</p>
                <h1 class="mt-1 text-2xl font-semibold tracking-tight md:text-3xl">Merchandise</h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Add, edit or remove the merch customers can buy on the site.
                </p>
            </div>
            <div class="flex gap-2">
                <Button as-child variant="outline" size="sm">
                    <Link href="/merchandise" target="_blank">View store</Link>
                </Button>
                <Button v-if="editingId" variant="outline" size="sm" @click="resetForm">
                    <Plus class="size-3.5" /> New product
                </Button>
            </div>
        </div>

        <div class="grid gap-5 xl:grid-cols-[0.92fr_1.08fr]">
            <Card class="h-fit xl:sticky xl:top-4">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-base">
                        <Pencil v-if="editingId" class="size-4" />
                        <Plus v-else class="size-4" />
                        {{ editingId ? 'Edit product' : 'Add a product' }}
                    </CardTitle>
                    <p v-if="editing" class="truncate text-xs text-muted-foreground">Editing “{{ editing.name }}”</p>
                </CardHeader>
                <CardContent>
                    <form class="space-y-4" @submit.prevent="submit">
                        <div>
                            <label for="product-name" class="text-xs font-medium">Product name</label>
                            <input id="product-name" v-model="form.name" type="text" required :class="inputClass" placeholder="Islandoz Finest Tee" />
                            <InputError :message="form.errors.name" class="mt-1" />
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label for="product-category" class="text-xs font-medium">Category</label>
                                <input id="product-category" v-model="form.category" type="text" required list="product-categories" :class="inputClass" placeholder="Apparel" />
                                <datalist id="product-categories">
                                    <option v-for="cat in categories" :key="cat" :value="cat" />
                                </datalist>
                                <InputError :message="form.errors.category" class="mt-1" />
                            </div>
                            <div>
                                <label for="product-price" class="text-xs font-medium">Price (KES)</label>
                                <input id="product-price" v-model="form.price" type="number" min="0" step="50" required :class="inputClass" placeholder="2500" />
                                <InputError :message="form.errors.price" class="mt-1" />
                            </div>
                        </div>

                        <div>
                            <label for="product-description" class="text-xs font-medium">Description</label>
                            <textarea id="product-description" v-model="form.description" rows="3" required :class="textareaClass" placeholder="Describe the product..." />
                            <InputError :message="form.errors.description" class="mt-1" />
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label for="product-sizes" class="text-xs font-medium">Sizes <span class="text-muted-foreground">(comma separated)</span></label>
                                <input id="product-sizes" v-model="form.sizes" type="text" :class="inputClass" placeholder="S, M, L, XL" />
                                <p class="mt-1 text-[11px] text-muted-foreground">Leave empty for one-size items.</p>
                                <InputError :message="form.errors.sizes" class="mt-1" />
                            </div>
                            <div>
                                <label for="product-colors" class="text-xs font-medium">Colours <span class="text-muted-foreground">(comma separated)</span></label>
                                <input id="product-colors" v-model="form.colors" type="text" :class="inputClass" placeholder="Black, White, Green" />
                                <p class="mt-1 text-[11px] text-muted-foreground">Customers will pick one when ordering.</p>
                                <InputError :message="form.errors.colors" class="mt-1" />
                            </div>
                        </div>

                        <div>
                            <span class="text-xs font-medium">Product image</span>
                            <div class="mt-1.5 flex items-center gap-3">
                                <div class="relative h-20 w-20 shrink-0 overflow-hidden rounded-md border bg-muted">
                                    <img
                                        v-if="imagePreview || editing?.image"
                                        :src="imagePreview ?? editing?.image ?? ''"
                                        alt=""
                                        class="h-full w-full object-cover"
                                    />
                                    <div v-else class="flex h-full items-center justify-center text-muted-foreground">
                                        <ShoppingBag class="size-6" />
                                    </div>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <input id="product-image" type="file" accept="image/jpeg,image/png,image/webp" :class="fileInputClass" @change="onImageChange" />
                                    <label v-if="editing?.image || form.image" class="mt-2 flex items-center gap-2 text-[11px] text-muted-foreground">
                                        <input v-model="form.remove_image" type="checkbox" class="size-3.5 rounded border accent-primary" />
                                        Remove current image
                                    </label>
                                </div>
                            </div>
                            <InputError :message="form.errors.image" class="mt-1" />
                        </div>

                        <div class="grid gap-3 sm:grid-cols-3">
                            <div>
                                <label for="product-sort" class="text-xs font-medium">Sort order</label>
                                <input id="product-sort" v-model="form.sort_order" type="number" min="0" :class="inputClass" placeholder="0" />
                            </div>
                            <label class="mt-6 flex cursor-pointer items-center gap-2.5 rounded-md border px-3 py-2">
                                <input v-model="form.in_stock" type="checkbox" class="size-4 rounded border accent-primary" />
                                <span class="text-sm">In stock</span>
                            </label>
                            <label class="mt-6 flex cursor-pointer items-center gap-2.5 rounded-md border px-3 py-2">
                                <input v-model="form.is_featured" type="checkbox" class="size-4 rounded border accent-primary" />
                                <span class="text-sm">Featured</span>
                            </label>
                        </div>

                        <div class="flex items-center gap-2 pt-1">
                            <Button type="submit" :disabled="form.processing">
                                {{ form.processing ? 'Saving…' : editingId ? 'Save changes' : 'Add product' }}
                            </Button>
                            <Button v-if="editingId" type="button" variant="ghost" @click="resetForm">
                                <X class="size-4" /> Cancel
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>

            <div class="space-y-3">
                <div v-if="!products.data.length" class="flex flex-col items-center gap-2 rounded-lg border border-dashed px-6 py-16 text-center">
                    <Package class="size-7 text-muted-foreground" />
                    <p class="text-sm font-medium">No products yet</p>
                    <p class="max-w-xs text-xs text-muted-foreground">Add your first merch item and it will appear in the store.</p>
                </div>

                <article
                    v-for="product in products.data"
                    :key="product.id"
                    class="flex gap-4 rounded-lg border bg-card p-4 transition-colors"
                    :class="editingId === product.id ? 'border-primary/60 ring-1 ring-primary/20' : ''"
                >
                    <div class="relative hidden h-24 w-24 shrink-0 overflow-hidden rounded-md bg-muted sm:block">
                        <img v-if="product.image" :src="product.image" :alt="product.name" class="h-full w-full object-cover" />
                        <div v-else class="flex h-full items-center justify-center text-muted-foreground">
                            <ShoppingBag class="size-7" />
                        </div>
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="truncate text-sm font-semibold">{{ product.name }}</h2>
                            <Badge variant="outline">{{ product.category }}</Badge>
                            <Badge v-if="product.is_featured" variant="secondary" class="gap-1"><Star class="size-3" /> Featured</Badge>
                            <Badge v-if="!product.in_stock" variant="destructive">Sold out</Badge>
                        </div>
                        <p class="mt-1 text-sm font-medium">{{ formatPrice(product.price) }}</p>
                        <p class="mt-1 text-xs text-muted-foreground">
                            <span v-if="product.sizes?.length">Sizes: {{ product.sizes.join(', ') }}</span>
                            <span v-if="product.sizes?.length && product.colors?.length"> · </span>
                            <span v-if="product.colors?.length">Colours: {{ product.colors.join(', ') }}</span>
                            <span v-if="!product.sizes?.length && !product.colors?.length">No size/colour options</span>
                        </p>

                        <div class="mt-3 flex flex-wrap items-center gap-1.5">
                            <Button variant="outline" size="sm" class="h-7 gap-1 text-xs" @click="edit(product)">
                                <Pencil class="size-3" /> Edit
                            </Button>
                            <Button variant="ghost" size="sm" class="h-7 gap-1 text-xs text-muted-foreground hover:text-destructive" @click="destroy(product)">
                                <Trash2 class="size-3" /> Delete
                            </Button>
                        </div>
                    </div>
                </article>

                <AdminPagination :paginator="products" />
            </div>
        </div>
    </div>
</template>
