<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string $type
 * @property string $genre
 * @property int $year
 * @property string|null $description
 * @property string|null $cover_image
 * @property string|null $media_url
 * @property string|null $duration
 * @property int $plays_count
 * @property bool $is_featured
 * @property Carbon $released_at
 */
#[Fillable([
    'title',
    'slug',
    'type',
    'genre',
    'year',
    'description',
    'cover_image',
    'media_url',
    'duration',
    'plays_count',
    'is_featured',
    'released_at',
])]
class Mix extends Model
{
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'released_at' => 'date',
            'year' => 'integer',
            'plays_count' => 'integer',
        ];
    }

    /**
     * @param  Builder<Mix>  $query
     */
    public function scopeAudio(Builder $query): void
    {
        $query->where('type', 'audio')->orderByDesc('released_at');
    }

    /**
     * @param  Builder<Mix>  $query
     */
    public function scopeVideo(Builder $query): void
    {
        $query->where('type', 'video')->orderByDesc('released_at');
    }
}
