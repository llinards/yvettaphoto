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
 * @property int $width
 * @property int $height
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
     * The address of the largest web size.
     */
    public function webUrl(): string
    {
        return $this->urlForWidth(max($this->web_widths ?? throw new LogicException("Photo {$this->id} has no web sizes yet.")));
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
     * @return array<string, string>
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
