<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'description', 'category_slug', 'cover_photo_url'])]
class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    public function getRouteKeyName(): string
    {
        return 'category_slug';
    }

    /**
     * @return HasMany<CategoryImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(CategoryImage::class)->chaperone();
    }
}
