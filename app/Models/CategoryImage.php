<?php

namespace App\Models;

use Database\Factories\CategoryImageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['category_id', 'image_name', 'title', 'alt_attribute', 'camera_model', 'camera_make', 'iso', 'f_number', 'exposure_time'])]
class CategoryImage extends Model
{
    /** @use HasFactory<CategoryImageFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
