<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string $image_path
 * @property string $category
 * @property string|null $credit
 * @property bool $is_featured
 * @property int $sort_order
 */
#[Fillable(['title', 'image_path', 'category', 'credit', 'is_featured', 'sort_order'])]
class GalleryImage extends Model
{
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
