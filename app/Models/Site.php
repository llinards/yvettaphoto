<?php

namespace App\Models;

use App\Enums\CoverTone;
use App\Enums\SiteText;
use App\Models\Concerns\HasPhotos;
use App\Models\Concerns\HasSearchDescription;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Spatie\MediaLibrary\HasMedia;

/**
 * The website itself: a single row with what belongs to no other page, such as the home cover, logo and footer.
 *
 * @property list<array{label: string, url: string}>|null $links
 * @property array<string, string>|null $texts The words the admin replaced, by the value of their SiteText.
 */
#[Fillable(['name', 'intro', 'cover_tone', 'accent_color', 'contact_email', 'links', 'footer', 'texts', 'search_description'])]
class Site extends Model implements HasMedia
{
    use HasPhotos, HasSearchDescription;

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

    public function automaticSearchDescription(): string
    {
        return implode(': ', array_filter([$this->name, $this->intro]));
    }

    public function text(SiteText $text): string
    {
        return $this->texts[$text->value] ?? $text->default();
    }

    protected function photoName(): string
    {
        return config('app.name');
    }

    /**
     * @return array{cover_tone: CoverTone::class, links: 'array', texts: 'array'}
     */
    protected function casts(): array
    {
        return [
            'cover_tone' => CoverTone::class,
            'links' => 'array',
            'texts' => 'array',
        ];
    }
}
