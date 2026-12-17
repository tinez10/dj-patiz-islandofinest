<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string $description
 * @property string $icon
 * @property string|null $starting_price
 * @property array<int, string>|null $features
 * @property int $sort_order
 */
#[Fillable([
    'title',
    'slug',
    'description',
    'icon',
    'starting_price',
    'features',
    'sort_order',
])]
class Service extends Model
{
    protected function casts(): array
    {
        return [
            'features' => 'array',
            'starting_price' => 'decimal:2',
            'sort_order' => 'integer',
        ];
    }
}
