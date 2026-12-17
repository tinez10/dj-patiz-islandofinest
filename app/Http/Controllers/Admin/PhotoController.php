<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGalleryPhotoRequest;
use App\Http\Requests\UpdateGalleryPhotoRequest;
use App\Http\Requests\UpdateSitePhotoRequest;
use App\Models\GalleryImage;
use App\Models\SiteImage;
use App\Support\ImageUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class PhotoController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/Photos', [
            'photos' => GalleryImage::query()
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->paginate(24),
            'categories' => GalleryImage::query()
                ->distinct()
                ->orderBy('category')
                ->pluck('category'),
            'slots' => SiteImage::forAdmin(),
            'defaultSortOrder' => (int) GalleryImage::query()->max('sort_order') + 1,
        ]);
    }

    public function store(StoreGalleryPhotoRequest $request): RedirectResponse
    {
        /** @var array<int, UploadedFile> $files */
        $files = $request->file('photos');
        $category = $request->string('category')->trim()->value();
        $credit = $request->string('credit')->trim()->value() ?: null;
        $sortOrder = (int) GalleryImage::query()->max('sort_order');

        foreach ($files as $file) {
            GalleryImage::query()->create([
                'title' => $this->titleFromFile($file),
                'image_path' => ImageUpload::store($file),
                'category' => $category,
                'credit' => $credit,
                'is_featured' => $request->boolean('is_featured'),
                'sort_order' => ++$sortOrder,
            ]);
        }

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => count($files) === 1
                ? 'Photo added to the gallery.'
                : count($files).' photos added to the gallery.',
        ]);

        return back();
    }

    public function update(UpdateGalleryPhotoRequest $request, GalleryImage $galleryImage): RedirectResponse
    {
        /** @var array<string, mixed> $data */
        $data = [
            'title' => $request->string('title')->trim()->value(),
            'category' => $request->string('category')->trim()->value(),
            'credit' => $request->string('credit')->trim()->value() ?: null,
            'is_featured' => $request->boolean('is_featured'),
        ];

        if ($request->filled('sort_order')) {
            $data['sort_order'] = (int) $request->integer('sort_order');
        }

        $photo = $request->file('photo');

        if ($photo instanceof UploadedFile) {
            ImageUpload::delete($galleryImage->image_path);
            $data['image_path'] = ImageUpload::store($photo);
        }

        $galleryImage->update($data);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Photo updated.',
        ]);

        return back();
    }

    public function destroy(GalleryImage $galleryImage): RedirectResponse
    {
        ImageUpload::delete($galleryImage->image_path);
        $galleryImage->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Photo removed.',
        ]);

        return back();
    }

    public function updateSlot(UpdateSitePhotoRequest $request, string $key): RedirectResponse
    {
        abort_unless(array_key_exists($key, SiteImage::SLOTS), 404);

        $photo = $request->file('photo');
        abort_unless($photo instanceof UploadedFile, 422);

        $path = ImageUpload::store($photo);
        $existing = SiteImage::query()->where('key', $key)->first();

        SiteImage::query()->updateOrCreate(
            ['key' => $key],
            ['image_path' => $path],
        );

        if ($existing && $existing->image_path !== SiteImage::SLOTS[$key]['default']) {
            ImageUpload::delete($existing->image_path);
        }

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => SiteImage::SLOTS[$key]['label'].' updated.',
        ]);

        return back();
    }

    public function destroySlot(string $key): RedirectResponse
    {
        abort_unless(array_key_exists($key, SiteImage::SLOTS), 404);

        $existing = SiteImage::query()->where('key', $key)->first();

        if ($existing) {
            ImageUpload::delete($existing->image_path);
            $existing->delete();
        }

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => SiteImage::SLOTS[$key]['label'].' reset to the default photo.',
        ]);

        return back();
    }

    private function titleFromFile(UploadedFile $file): string
    {
        $name = Str::beforeLast($file->getClientOriginalName(), '.');

        return Str::limit(Str::headline($name), 255, '');
    }
}
