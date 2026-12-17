<?php

use App\Models\GalleryImage;
use App\Models\SiteImage;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function adminUser(): User
{
    return User::factory()->create(['is_admin' => true]);
}

test('guests cannot manage photos', function () {
    $this->get('/admin/photos')->assertRedirect(route('login'));
});

test('non admins cannot manage photos', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/admin/photos')
        ->assertForbidden();
});

test('admins can upload several gallery photos at once', function () {
    Storage::fake('images');

    $this->actingAs(adminUser())
        ->post('/admin/photos', [
            'photos' => [
                UploadedFile::fake()->image('first-set.jpg'),
                UploadedFile::fake()->image('rooftop.png'),
            ],
            'category' => 'Live Sets',
            'credit' => 'Shot by Wanjiru',
            'is_featured' => true,
        ])
        ->assertRedirect();

    expect(GalleryImage::query()->count())->toBe(2);

    $photos = GalleryImage::query()->orderBy('sort_order')->get();

    expect($photos[0]->title)->toBe('First Set')
        ->and($photos[0]->category)->toBe('Live Sets')
        ->and($photos[0]->credit)->toBe('Shot by Wanjiru')
        ->and($photos[0]->is_featured)->toBeTrue()
        ->and($photos[0]->image_path)->toStartWith('/images/uploads/')
        ->and($photos[0]->sort_order)->toBe(1)
        ->and($photos[1]->sort_order)->toBe(2);

    Storage::disk('images')->assertExists(str_replace('/images/', '', $photos[0]->image_path));
});

test('admins can update and replace a gallery photo', function () {
    Storage::fake('images');

    $photo = GalleryImage::query()->create([
        'title' => 'Old title',
        'image_path' => '/images/uploads/old.jpg',
        'category' => 'Live Sets',
        'sort_order' => 3,
    ]);
    Storage::disk('images')->put('uploads/old.jpg', 'old');

    $this->actingAs(adminUser())
        ->patch("/admin/photos/{$photo->id}", [
            'title' => 'Main stage',
            'category' => 'Festivals',
            'credit' => 'Islando team',
            'is_featured' => true,
            'sort_order' => 1,
            'photo' => UploadedFile::fake()->image('main-stage.jpg'),
        ])
        ->assertRedirect();

    $photo->refresh();

    expect($photo->title)->toBe('Main stage')
        ->and($photo->category)->toBe('Festivals')
        ->and($photo->sort_order)->toBe(1)
        ->and($photo->is_featured)->toBeTrue()
        ->and($photo->image_path)->not->toBe('/images/uploads/old.jpg');

    Storage::disk('images')->assertMissing('uploads/old.jpg');
    Storage::disk('images')->assertExists(str_replace('/images/', '', $photo->image_path));
});

test('admins can delete a gallery photo and its upload', function () {
    Storage::fake('images');

    $photo = GalleryImage::query()->create([
        'title' => 'Delete me',
        'image_path' => '/images/uploads/delete-me.jpg',
        'category' => 'Live Sets',
        'sort_order' => 1,
    ]);
    Storage::disk('images')->put('uploads/delete-me.jpg', 'photo');

    $this->actingAs(adminUser())
        ->delete("/admin/photos/{$photo->id}")
        ->assertRedirect();

    expect(GalleryImage::query()->count())->toBe(0);
    Storage::disk('images')->assertMissing('uploads/delete-me.jpg');
});

test('seeded placeholder files are never deleted', function () {
    Storage::fake('images');

    $photo = GalleryImage::query()->create([
        'title' => 'Seeded shot',
        'image_path' => '/images/gallery-1.jpg',
        'category' => 'Live Sets',
        'sort_order' => 1,
    ]);
    Storage::disk('images')->put('gallery-1.jpg', 'placeholder');

    $this->actingAs(adminUser())
        ->delete("/admin/photos/{$photo->id}")
        ->assertRedirect();

    Storage::disk('images')->assertExists('gallery-1.jpg');
});

test('admins can replace a fixed site photo and reset it to the default', function () {
    Storage::fake('images');

    $admin = adminUser();

    $this->actingAs($admin)
        ->post('/admin/photos/slots/hero', [
            'photo' => UploadedFile::fake()->image('my-portrait.jpg'),
        ])
        ->assertRedirect();

    $slot = SiteImage::query()->where('key', 'hero')->firstOrFail();

    expect($slot->image_path)->toStartWith('/images/uploads/')
        ->and(SiteImage::resolved()['hero'])->toBe($slot->image_path)
        ->and(SiteImage::resolved()['about'])->toBe('/images/about.jpg');

    $this->actingAs($admin)
        ->delete('/admin/photos/slots/hero')
        ->assertRedirect();

    expect(SiteImage::query()->count())->toBe(0)
        ->and(SiteImage::resolved()['hero'])->toBe('/images/hero.jpg');
});

test('unknown site photo slots are rejected', function () {
    Storage::fake('images');

    $this->actingAs(adminUser())
        ->post('/admin/photos/slots/unknown', [
            'photo' => UploadedFile::fake()->image('nope.jpg'),
        ])
        ->assertNotFound();
});

test('uploaded photos are validated', function () {
    Storage::fake('images');

    $this->actingAs(adminUser())
        ->post('/admin/photos', [
            'photos' => [UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf')],
            'category' => 'Live Sets',
        ])
        ->assertSessionHasErrors('photos.0');

    expect(GalleryImage::query()->count())->toBe(0);
});
