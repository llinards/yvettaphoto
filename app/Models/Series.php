<?php

namespace App\Models;

use App\Models\Concerns\HasPhotos;
use Database\Factories\SeriesFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;

#[Fillable(['title', 'description'])]
class Series extends Model implements HasMedia
{
    /** @use HasFactory<SeriesFactory> */
    use HasFactory, HasPhotos;

    protected static function booted(): void
    {
        static::creating(function (Series $series): void {
            $series->slug ??= self::freeSlug($series->title);
            $series->position ??= (int) self::max('position') + 1;
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected function photoName(): string
    {
        return $this->title;
    }

    private static function freeSlug(string $title): string
    {
        $base = $slug = Str::slug($title) ?: 'series';

        for ($number = 2; self::where('slug', $slug)->exists(); $number++) {
            $slug = "{$base}-{$number}";
        }

        return $slug;
    }
}
