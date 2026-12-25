<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * The address comes from the first title and never changes afterwards, so links and search results keep working.
 */
trait HasFixedSlug
{
    protected static function bootHasFixedSlug(): void
    {
        static::creating(function (self $model): void {
            $model->slug ??= $model->freeSlug();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    private function freeSlug(): string
    {
        $base = $slug = Str::slug($this->title) ?: Str::kebab(class_basename($this));

        for ($number = 2; in_array($slug, $this->reservedSlugs(), true) || self::where('slug', $slug)->exists(); $number++) {
            $slug = "{$base}-{$number}";
        }

        return $slug;
    }

    /**
     * Addresses that something else already uses.
     *
     * @return list<string>
     */
    protected function reservedSlugs(): array
    {
        return [];
    }
}
