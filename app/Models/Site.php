<?php

namespace App\Models;

use App\Enums\CoverTone;
use App\Models\Concerns\HasPhotos;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Spatie\MediaLibrary\HasMedia;

/**
 * The website itself: a single row with what belongs to no other page, such as the home cover, logo and footer.
 *
 * @property list<array{label: string, url: string}>|null $links
 */
#[Fillable(['name', 'intro', 'cover_tone', 'accent_color', 'contact_email', 'links', 'footer', 'search_description'])]
class Site extends Model implements HasMedia
{
    use HasPhotos;

    public static function current(): self
    {
        return self::query()->first() ?? self::query()->create()->refresh();
    }

    /**
     * @return MorphOne<Photo, $this>
     */
    public function logo(): MorphOne
    {
        return $this->newestPhoto('logo');
    }

    protected function photoName(): string
    {
        return config('app.name');
    }

    /**
     * @return array{cover_tone: CoverTone::class, links: 'array'}
     */
    protected function casts(): array
    {
        return [
            'cover_tone' => CoverTone::class,
            'links' => 'array',
        ];
    }
}
