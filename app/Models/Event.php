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
 * @property string $description
 * @property string $venue
 * @property string $city
 * @property Carbon $starts_at
 * @property Carbon|null $ends_at
 * @property string|null $poster_image
 * @property string|null $ticket_price
 * @property bool $is_free
 * @property string|null $ticket_url
 * @property bool $is_featured
 */
#[Fillable([
    'title',
    'slug',
    'description',
    'venue',
    'city',
    'starts_at',
    'ends_at',
    'poster_image',
    'ticket_price',
    'is_free',
    'ticket_url',
    'is_featured',
])]
class Event extends Model
{
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_featured' => 'boolean',
            'is_free' => 'boolean',
            'ticket_price' => 'decimal:2',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @param  Builder<Event>  $query
     */
    public function scopeUpcoming(Builder $query): void
    {
        $query->where('starts_at', '>=', now())->orderBy('starts_at');
    }

    /**
     * @param  Builder<Event>  $query
     */
    public function scopePast(Builder $query): void
    {
        $query->where('starts_at', '<', now())->orderByDesc('starts_at');
    }
}
