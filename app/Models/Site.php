<?php

namespace App\Models;

use App\Models\Concerns\HasPhotos;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;

/**
 * The website itself: a single row that owns what belongs to no other page, such as the home cover.
 */
class Site extends Model implements HasMedia
{
    use HasPhotos;

    public static function current(): self
    {
        return self::query()->firstOrCreate();
    }

    protected function photoName(): string
    {
        return config('app.name');
    }
}
