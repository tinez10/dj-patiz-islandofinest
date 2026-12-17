<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUpload
{
    /**
     * Folder inside the "images" disk where admin uploads are kept.
     */
    public const DIRECTORY = 'uploads';

    /**
     * Store an uploaded photo and return its public path.
     */
    public static function store(UploadedFile $file): string
    {
        $path = $file->store(self::DIRECTORY, 'images');

        return '/images/'.$path;
    }

    /**
     * Delete a previously uploaded photo. Files outside the uploads folder
     * (the seeded placeholder images) are never touched.
     */
    public static function delete(?string $path): void
    {
        if (! $path || ! Str::startsWith($path, '/images/'.self::DIRECTORY.'/')) {
            return;
        }

        Storage::disk('images')->delete(Str::after($path, '/images/'));
    }
}
