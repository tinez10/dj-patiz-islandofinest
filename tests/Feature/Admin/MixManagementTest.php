<?php

use App\Models\Mix;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function mixAdmin(): User
{
    return User::factory()->create(['is_admin' => true]);
}

function mixPayload(array $overrides = []): array
{
    return [
        'title' => 'Rooftop Roots Session',
        'type' => 'video',
        'genre' => 'Roots Reggae',
        'year' => '2027',
        'released_at' => '2027-01-20',
        'description' => 'A sunset set on a Nairobi rooftop.',
        'media_url' => 'https://youtube.com/watch?v=example',
        'duration' => '1:02:15',
        'is_featured' => true,
        ...$overrides,
    ];
}

test('guests cannot manage mixes and videos', function () {
    $this->get('/admin/mixes')->assertRedirect(route('login'));
});

test('admins can publish a video with an uploaded cover', function () {
    Storage::fake('images');

    $this->actingAs(mixAdmin())
        ->post('/admin/mixes', mixPayload([
            'cover' => UploadedFile::fake()->image('cover.jpg'),
        ]))
        ->assertRedirect();

    $mix = Mix::query()->firstOrFail();

    expect($mix->type)->toBe('video')
        ->and($mix->slug)->toBe('rooftop-roots-session')
        ->and($mix->genre)->toBe('Roots Reggae')
        ->and($mix->is_featured)->toBeTrue()
        ->and($mix->cover_image)->toStartWith('/images/uploads/');

    Storage::disk('images')->assertExists(
        str_replace('/images/', '', $mix->cover_image),
    );
});

test('admins can add an audio mix without a cover', function () {
    Storage::fake('images');

    $this->actingAs(mixAdmin())
        ->post('/admin/mixes', mixPayload([
            'title' => 'Dub Plate Pressure',
            'type' => 'audio',
            'media_url' => 'https://example.com/dub-plate.mp3',
            'is_featured' => false,
        ]))
        ->assertRedirect();

    $mix = Mix::query()->firstOrFail();

    expect($mix->type)->toBe('audio')
        ->and($mix->cover_image)->toBeNull()
        ->and($mix->media_url)->toBe('https://example.com/dub-plate.mp3');
});

test('admins can replace and remove a video cover', function () {
    Storage::fake('images');

    $mix = Mix::query()->create([
        ...mixPayload(['title' => 'Old video']),
        'slug' => 'old-video',
        'cover_image' => '/images/uploads/old-cover.jpg',
    ]);
    Storage::disk('images')->put('uploads/old-cover.jpg', 'old');

    $this->actingAs(mixAdmin())
        ->patch("/admin/mixes/{$mix->id}", mixPayload([
            'title' => 'Old video',
            'cover' => UploadedFile::fake()->image('new-cover.webp'),
        ]))
        ->assertRedirect();

    $mix->refresh();

    expect($mix->cover_image)->toStartWith('/images/uploads/')
        ->and($mix->cover_image)->not->toBe('/images/uploads/old-cover.jpg');

    Storage::disk('images')->assertMissing('uploads/old-cover.jpg');

    $this->actingAs(mixAdmin())
        ->patch("/admin/mixes/{$mix->id}", mixPayload([
            'title' => 'Old video',
            'remove_cover' => true,
        ]))
        ->assertRedirect();

    expect($mix->refresh()->cover_image)->toBeNull();
});

test('deleting a video removes its upload but keeps seeded covers', function () {
    Storage::fake('images');

    $seeded = Mix::query()->create([
        ...mixPayload(['title' => 'Seeded cover']),
        'slug' => 'seeded-cover',
        'cover_image' => '/images/gallery-4.jpg',
    ]);
    Storage::disk('images')->put('gallery-4.jpg', 'placeholder');

    $uploaded = Mix::query()->create([
        ...mixPayload(['title' => 'Uploaded cover']),
        'slug' => 'uploaded-cover',
        'cover_image' => '/images/uploads/cover.jpg',
    ]);
    Storage::disk('images')->put('uploads/cover.jpg', 'cover');

    $this->actingAs(mixAdmin())
        ->delete("/admin/mixes/{$uploaded->id}")
        ->assertRedirect();

    expect($uploaded->fresh())->toBeNull();
    Storage::disk('images')->assertMissing('uploads/cover.jpg');

    $this->actingAs(mixAdmin())
        ->delete("/admin/mixes/{$seeded->id}")
        ->assertRedirect();

    Storage::disk('images')->assertExists('gallery-4.jpg');
});

test('covers must be images', function () {
    Storage::fake('images');

    $this->actingAs(mixAdmin())
        ->post('/admin/mixes', mixPayload([
            'cover' => UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf'),
        ]))
        ->assertSessionHasErrors('cover');

    expect(Mix::query()->count())->toBe(0);
});
