<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property string $event_type
 * @property string $event_date
 * @property string|null $venue
 * @property string|null $city
 * @property int|null $guests
 * @property string|null $budget
 * @property string|null $message
 * @property string $status
 */
#[Fillable([
    'name',
    'email',
    'phone',
    'event_type',
    'event_date',
    'venue',
    'city',
    'guests',
    'budget',
    'message',
    'status',
])]
class Booking extends Model
{
    public const STATUSES = ['pending', 'confirmed', 'completed', 'cancelled'];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'budget' => 'decimal:2',
        ];
    }

    /**
     * @param  Builder<Booking>  $query
     */
    public function scopeUnread(Builder $query): void
    {
        $query->where('status', 'pending');
    }
}
