<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string $description
 * @property string $price
 * @property string|null $image
 * @property string $category
 * @property array<int, string>|null $sizes
 * @property array<int, string>|null $colors
 * @property bool $in_stock
 * @property bool $is_featured
 * @property int $sort_order
 */
#[Fillable([
    'name',
    'slug',
    'description',
    'price',
    'image',
    'category',
    'sizes',
    'colors',
    'in_stock',
    'is_featured',
    'sort_order',
])]
class Product extends Model
{
    protected function casts(): array
    {
        return [
            'sizes' => 'array',
            'colors' => 'array',
            'in_stock' => 'boolean',
            'is_featured' => 'boolean',
            'price' => 'decimal:2',
            'sort_order' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
