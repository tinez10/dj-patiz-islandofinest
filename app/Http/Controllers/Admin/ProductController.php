<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use App\Support\ImageUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/Products', [
            'products' => Product::query()
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->paginate(20),
            'categories' => Product::query()
                ->distinct()
                ->orderBy('category')
                ->pluck('category'),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $this->productData($request);
        $image = $request->file('image');

        if ($image instanceof UploadedFile) {
            $data['image'] = ImageUpload::store($image);
        }

        Product::query()->create([
            ...$data,
            'slug' => $this->uniqueSlug($request->validated('name')),
        ]);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Product added to the merch store.',
        ]);

        return back();
    }

    public function update(StoreProductRequest $request, Product $product): RedirectResponse
    {
        $data = $this->productData($request);
        $image = $request->file('image');

        if ($image instanceof UploadedFile) {
            ImageUpload::delete($product->image);
            $data['image'] = ImageUpload::store($image);
        } elseif ($request->boolean('remove_image')) {
            ImageUpload::delete($product->image);
            $data['image'] = null;
        }

        $product->update($data);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Product updated.',
        ]);

        return back();
    }

    public function destroy(Product $product): RedirectResponse
    {
        ImageUpload::delete($product->image);
        $product->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Product removed.',
        ]);

        return back();
    }

    /**
     * @return array<string, mixed>
     */
    private function productData(StoreProductRequest $request): array
    {
        /** @var array<string, mixed> $data */
        $data = Arr::except($request->validated(), ['image', 'remove_image']);

        $data['sizes'] = $this->splitList($request->input('sizes'));
        $data['colors'] = $this->splitList($request->input('colors'));

        if (! $request->filled('sort_order')) {
            unset($data['sort_order']);
        }

        return $data;
    }

    /**
     * @return array<int, string>|null
     */
    private function splitList(mixed $value): ?array
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        $items = array_values(array_filter(array_map(
            static fn (string $item): string => trim($item),
            explode(',', $value),
        ), static fn (string $item): bool => $item !== ''));

        return $items === [] ? null : $items;
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'product';
        $slug = $base;
        $suffix = 2;

        while (Product::query()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
