<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * @property int $id
 * @property string $key
 * @property string $image_path
 */
#[Fillable(['key', 'image_path'])]
class SiteImage extends Model
{
    /**
     * Fixed photo slots on the public site, with the file used until a
     * replacement is uploaded through the admin.
     *
     * @var array<string, array{label: string, hint: string, default: string}>
     */
    public const SLOTS = [
        'hero' => [
            'label' => 'Homepage hero portrait',
            'hint' => 'Tall portrait shown beside the homepage headline.',
            'default' => '/images/hero.jpg',
        ],
        'about' => [
            'label' => 'Bio portrait',
            'hint' => 'Shown on the homepage story section and the About page.',
            'default' => '/images/about.jpg',
        ],
        'cta' => [
            'label' => 'Booking banner background',
            'hint' => 'Wide shot behind the “book the DJ” call to action.',
            'default' => '/images/gallery-4.jpg',
        ],
    ];

    /**
     * Resolved photo paths for every slot, keyed by slot name.
     *
     * @return array<string, string>
     */
    public static function resolved(): array
    {
        /** @var Collection<string, string> $overrides */
        $overrides = static::query()->pluck('image_path', 'key');

        return collect(self::SLOTS)
            ->map(fn (array $slot, string $key): string => $overrides[$key] ?? $slot['default'])
            ->all();
    }

    /**
     * Slot details for the admin photo manager.
     *
     * @return list<array{key: string, label: string, hint: string, path: string, default: string, is_custom: bool}>
     */
    public static function forAdmin(): array
    {
        /** @var Collection<string, string> $overrides */
        $overrides = static::query()->pluck('image_path', 'key');

        return array_values(
            collect(self::SLOTS)
                ->map(fn (array $slot, string $key): array => [
                    'key' => $key,
                    'label' => $slot['label'],
                    'hint' => $slot['hint'],
                    'path' => $overrides[$key] ?? $slot['default'],
                    'default' => $slot['default'],
                    'is_custom' => $overrides->has($key),
                ])
                ->all(),
        );
    }
}
