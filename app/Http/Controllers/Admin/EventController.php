<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Models\Event;
use App\Support\ImageUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class EventController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/Events', [
            'events' => Event::query()->orderByDesc('starts_at')->paginate(12),
        ]);
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        $data = $this->eventData($request);
        $poster = $request->file('poster');

        if ($poster instanceof UploadedFile) {
            $data['poster_image'] = ImageUpload::store($poster);
        }

        Event::query()->create([
            ...$data,
            'slug' => $this->uniqueSlug($request->validated('title')),
        ]);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Event added to the calendar.',
        ]);

        return back();
    }

    public function update(StoreEventRequest $request, Event $event): RedirectResponse
    {
        $data = $this->eventData($request);
        $poster = $request->file('poster');

        if ($poster instanceof UploadedFile) {
            ImageUpload::delete($event->poster_image);
            $data['poster_image'] = ImageUpload::store($poster);
        } elseif ($request->boolean('remove_poster')) {
            ImageUpload::delete($event->poster_image);
            $data['poster_image'] = null;
        }

        $event->update($data);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Event updated.',
        ]);

        return back();
    }

    public function destroy(Event $event): RedirectResponse
    {
        ImageUpload::delete($event->poster_image);
        $event->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Event removed.',
        ]);

        return back();
    }

    /**
     * @return array<string, mixed>
     */
    private function eventData(StoreEventRequest $request): array
    {
        /** @var array<string, mixed> $data */
        $data = Arr::except($request->validated(), ['poster', 'remove_poster']);

        if ($request->boolean('is_free')) {
            $data['ticket_price'] = null;
            $data['is_free'] = true;
        }

        return $data;
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'event';
        $slug = $base;
        $suffix = 2;

        while (Event::query()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
