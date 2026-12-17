<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMixRequest;
use App\Models\Mix;
use App\Support\ImageUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class MixController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/Mixes', [
            'mixes' => Mix::query()
                ->orderByDesc('released_at')
                ->orderByDesc('id')
                ->paginate(12),
            'genres' => Mix::query()
                ->distinct()
                ->orderBy('genre')
                ->pluck('genre'),
            'currentYear' => (int) now()->year,
        ]);
    }

    public function store(StoreMixRequest $request): RedirectResponse
    {
        $data = $this->mixData($request);
        $cover = $request->file('cover');

        if ($cover instanceof UploadedFile) {
            $data['cover_image'] = ImageUpload::store($cover);
        }

        Mix::query()->create([
            ...$data,
            'slug' => $this->uniqueSlug($request->validated('title')),
        ]);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => $data['type'] === 'video' ? 'Video added.' : 'Mix added.',
        ]);

        return back();
    }

    public function update(StoreMixRequest $request, Mix $mix): RedirectResponse
    {
        $data = $this->mixData($request);
        $cover = $request->file('cover');

        if ($cover instanceof UploadedFile) {
            ImageUpload::delete($mix->cover_image);
            $data['cover_image'] = ImageUpload::store($cover);
        } elseif ($request->boolean('remove_cover')) {
            ImageUpload::delete($mix->cover_image);
            $data['cover_image'] = null;
        }

        $mix->update($data);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => $mix->type === 'video' ? 'Video updated.' : 'Mix updated.',
        ]);

        return back();
    }

    public function destroy(Mix $mix): RedirectResponse
    {
        ImageUpload::delete($mix->cover_image);
        $mix->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => $mix->type === 'video' ? 'Video removed.' : 'Mix removed.',
        ]);

        return back();
    }

    /**
     * @return array<string, mixed>
     */
    private function mixData(StoreMixRequest $request): array
    {
        /** @var array<string, mixed> $data */
        $data = Arr::except($request->validated(), ['cover', 'remove_cover']);

        if (! $request->filled('plays_count')) {
            unset($data['plays_count']);
        }

        return $data;
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'mix';
        $slug = $base;
        $suffix = 2;

        while (Mix::query()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
