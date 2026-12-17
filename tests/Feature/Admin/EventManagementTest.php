<?php

use App\Models\Event;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function eventAdmin(): User
{
    return User::factory()->create(['is_admin' => true]);
}

function eventPayload(array $overrides = []): array
{
    return [
        'title' => 'Islando Finest Live',
        'description' => 'A night of roots reggae and dancehall.',
        'venue' => 'The Alchemist',
        'city' => 'Nairobi',
        'starts_at' => '2027-02-14 20:00:00',
        'ends_at' => '2027-02-15 02:00:00',
        'is_featured' => false,
        ...$overrides,
    ];
}

test('guests cannot manage events', function () {
    $this->get('/admin/events')->assertRedirect(route('login'));
});

test('admins can create a paid event with an uploaded poster', function () {
    Storage::fake('images');

    $this->actingAs(eventAdmin())
        ->post('/admin/events', eventPayload([
            'poster' => UploadedFile::fake()->image('flyer.jpg'),
            'ticket_price' => '2500',
            'ticket_url' => 'https://tickets.example.com/islando',
            'is_featured' => true,
        ]))
        ->assertRedirect();

    $event = Event::query()->firstOrFail();

    expect($event->title)->toBe('Islando Finest Live')
        ->and($event->slug)->toBe('islando-finest-live')
        ->and($event->is_free)->toBeFalse()
        ->and($event->ticket_price)->toBe('2500.00')
        ->and($event->is_featured)->toBeTrue()
        ->and($event->poster_image)->toStartWith('/images/uploads/');

    Storage::disk('images')->assertExists(
        str_replace('/images/', '', $event->poster_image),
    );
});

test('free events are saved without a ticket price', function () {
    Storage::fake('images');

    $this->actingAs(eventAdmin())
        ->post('/admin/events', eventPayload([
            'is_free' => true,
            'ticket_price' => '2500',
        ]))
        ->assertRedirect();

    $event = Event::query()->firstOrFail();

    expect($event->is_free)->toBeTrue()
        ->and($event->ticket_price)->toBeNull();
});

test('admins can replace a poster and switch an event to free entry', function () {
    Storage::fake('images');

    $event = Event::query()->create([
        ...eventPayload(['title' => 'Old show']),
        'slug' => 'old-show',
        'poster_image' => '/images/uploads/old-poster.jpg',
        'ticket_price' => '1500',
    ]);
    Storage::disk('images')->put('uploads/old-poster.jpg', 'old');

    $this->actingAs(eventAdmin())
        ->patch("/admin/events/{$event->id}", eventPayload([
            'title' => 'Old show',
            'poster' => UploadedFile::fake()->image('new-poster.png'),
            'is_free' => true,
        ]))
        ->assertRedirect();

    $event->refresh();

    expect($event->is_free)->toBeTrue()
        ->and($event->ticket_price)->toBeNull()
        ->and($event->poster_image)->toStartWith('/images/uploads/')
        ->and($event->poster_image)->not->toBe('/images/uploads/old-poster.jpg');

    Storage::disk('images')->assertMissing('uploads/old-poster.jpg');
    Storage::disk('images')->assertExists(
        str_replace('/images/', '', $event->poster_image),
    );
});

test('admins can remove an event poster', function () {
    Storage::fake('images');

    $event = Event::query()->create([
        ...eventPayload(['title' => 'Poster show']),
        'slug' => 'poster-show',
        'poster_image' => '/images/uploads/poster.jpg',
    ]);
    Storage::disk('images')->put('uploads/poster.jpg', 'poster');

    $this->actingAs(eventAdmin())
        ->patch("/admin/events/{$event->id}", eventPayload([
            'title' => 'Poster show',
            'remove_poster' => true,
        ]))
        ->assertRedirect();

    expect($event->refresh()->poster_image)->toBeNull();
    Storage::disk('images')->assertMissing('uploads/poster.jpg');
});

test('seeded event posters are never deleted', function () {
    Storage::fake('images');

    $event = Event::query()->create([
        ...eventPayload(['title' => 'Seeded show']),
        'slug' => 'seeded-show',
        'poster_image' => '/images/gallery-1.jpg',
    ]);
    Storage::disk('images')->put('gallery-1.jpg', 'placeholder');

    $this->actingAs(eventAdmin())
        ->delete("/admin/events/{$event->id}")
        ->assertRedirect();

    expect(Event::query()->count())->toBe(0);
    Storage::disk('images')->assertExists('gallery-1.jpg');
});

test('event posters must be images', function () {
    Storage::fake('images');

    $this->actingAs(eventAdmin())
        ->post('/admin/events', eventPayload([
            'poster' => UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf'),
        ]))
        ->assertSessionHasErrors('poster');

    expect(Event::query()->count())->toBe(0);
});
