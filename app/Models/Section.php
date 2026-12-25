<?php

namespace App\Models;

use App\Enums\SectionType;
use App\Models\Concerns\HasPhotos;
use App\Models\Concerns\HasPosition;
use Database\Factories\SectionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;

/**
 * One block of a page: a text, an image, or a text that opens with a button. Its image is its cover photo.
 */
#[Fillable(['type', 'label', 'body', 'body_lv', 'is_visible'])]
class Section extends Model implements HasMedia
{
    /** @use HasFactory<SectionFactory> */
    use HasFactory, HasPhotos, HasPosition;

    /**
     * @return BelongsTo<Page, $this>
     */
    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    protected function photoName(): string
    {
        return $this->page()->value('title') ?? '';
    }

    /**
     * @return Builder<static>
     */
    protected function siblings(): Builder
    {
        return static::query()->where('page_id', $this->page_id);
    }

    /**
     * @return array{type: SectionType::class, is_visible: 'boolean'}
     */
    protected function casts(): array
    {
        return [
            'type' => SectionType::class,
            'is_visible' => 'boolean',
        ];
    }
}
