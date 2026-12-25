<?php

namespace App\Models;

use Database\Factories\PhotoFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;
use LogicException;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * @property string|null $title
 * @property string|null $alt
 * @property int|null $source_id The photo this cover was chosen from. It gives the cover its description.
 * @property int $width
 * @property int $height
 * @property int $focus_x
 * @property int $focus_y
 * @property array{make?: string, model?: string, lens?: string, iso?: int, aperture?: float, exposure?: string}|null $camera
 * @property list<int>|null $web_widths
 * @property string|null $legacy_key
 * @property string|null $legacy_path
 */
class Photo extends Media
{
    /** @use HasFactory<PhotoFactory> */
    use HasFactory;

    protected $table = 'media';

    protected static function booted(): void
    {
        static::updated(function (Photo $photo): void {
            if ($photo->wasChanged('alt')) {
                self::where('source_id', $photo->id)->update(['alt' => $photo->alt]);
            }
        });
        static::deleted(fn (Photo $photo) => Storage::disk((string) $photo->conversions_disk)->deleteDirectory($photo->uuid));
    }

    public function isReady(): bool
    {
        return $this->web_widths !== null;
    }

    public function webPath(int $width): string
    {
        return "{$this->uuid}/{$this->name}-{$width}.webp";
    }

    public function ratio(): float
    {
        return round($this->width / $this->height, 4);
    }

    /**
     * The part of the photo that stays visible when a page crops it, as a CSS object-position.
     */
    public function focus(): string
    {
        return "{$this->focus_x}% {$this->focus_y}%";
    }

    /**
     * The address of the largest web size.
     */
    public function webUrl(): string
    {
        return $this->urlForWidth(max($this->web_widths ?? throw new LogicException("Photo {$this->id} has no web sizes yet.")));
    }

    /**
     * The whole photo as a JPEG for shared links, because not every app can show WebP.
     */
    public function sharePath(): string
    {
        return "{$this->uuid}/{$this->name}-share.jpg";
    }

    public function shareUrl(): string
    {
        return Storage::disk((string) $this->conversions_disk)->url($this->sharePath());
    }

    /**
     * @return array{int, int} The width and height, at most 1200 pixels on the longest side.
     */
    public function shareSize(): array
    {
        $scale = min(1, 1200 / max($this->width, $this->height));

        return [(int) round($this->width * $scale), (int) round($this->height * $scale)];
    }

    public function srcset(): string
    {
        return collect($this->web_widths)
            ->map(fn (int $width): string => "{$this->urlForWidth($width)} {$width}w")
            ->implode(', ');
    }

    /**
     * Photos whose web sizes have been made.
     *
     * @param  Builder<Photo>  $query
     */
    #[Scope]
    protected function ready(Builder $query): void
    {
        $query->whereNotNull('web_widths');
    }

    /**
     * @return array{camera: 'array', web_widths: 'array'}
     */
    protected function casts(): array
    {
        return [
            'camera' => 'array',
            'web_widths' => 'array',
        ];
    }

    private function urlForWidth(int $width): string
    {
        return Storage::disk((string) $this->conversions_disk)->url($this->webPath($width));
    }
}
