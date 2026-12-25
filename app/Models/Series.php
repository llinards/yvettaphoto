<?php

namespace App\Models;

use App\Models\Concerns\HasFixedSlug;
use App\Models\Concerns\HasPhotos;
use App\Models\Concerns\HasPosition;
use App\Models\Concerns\HasSearchDescription;
use App\Support\RichText;
use Database\Factories\SeriesFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;

/**
 * The portfolio shows the highest position first, so a new series starts at the top.
 */
#[Fillable(['title', 'title_lv', 'description', 'description_lv', 'is_visible', 'search_description'])]
class Series extends Model implements HasMedia
{
    /** @use HasFactory<SeriesFactory> */
    use HasFactory, HasFixedSlug, HasPhotos, HasPosition, HasSearchDescription;

    public function fullTitle(): string
    {
        return implode(' / ', array_filter([$this->title, $this->title_lv]));
    }

    public function automaticSearchDescription(): string
    {
        return RichText::excerpt($this->description ?? $this->description_lv) ?: "{$this->fullTitle()}: a photo series by ".Site::current()->name.'.';
    }

    /**
     * What visitors see, in the portfolio's order.
     *
     * @param  Builder<Series>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_visible', true)->orderByDesc('position');
    }

    protected function photoName(): string
    {
        return $this->title;
    }

    /**
     * @return array{is_visible: 'boolean'}
     */
    protected function casts(): array
    {
        return ['is_visible' => 'boolean'];
    }
}
