<?php

namespace App\Models;

use App\Enums\PageType;
use App\Models\Concerns\HasFixedSlug;
use App\Models\Concerns\HasPosition;
use App\Models\Concerns\HasSearchDescription;
use App\Support\RichText;
use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * One entry of the menu with its title and search text. Pages with sections also hold their own content.
 */
#[Fillable(['title', 'menu_title', 'is_in_menu', 'is_visible', 'search_description'])]
class Page extends Model
{
    /** @use HasFactory<PageFactory> */
    use HasFactory, HasFixedSlug, HasPosition, HasSearchDescription;

    protected static function booted(): void
    {
        static::deleting(fn (Page $page) => $page->sections()->get()->each->delete());
    }

    /**
     * @return HasMany<Section, $this>
     */
    public function sections(): HasMany
    {
        return $this->hasMany(Section::class)->orderBy('position');
    }

    public function url(): string
    {
        return $this->type === PageType::Home ? route('home') : url($this->slug);
    }

    public function automaticSearchDescription(): string
    {
        $artist = Site::current()->name;

        return match ($this->type) {
            PageType::Home => Site::current()->searchDescription(),
            PageType::Portfolio => "Photo series by {$artist}: ".Series::published()->take(4)->pluck('title')->implode(', ').' and more.',
            PageType::News => "Exhibitions, awards and publications of {$artist}. Latest: ".(Post::published()->first()->title ?? 'coming soon').'.',
            PageType::Contact => "Write to {$artist} about prints, exhibitions and licences.",
            PageType::Content => RichText::excerpt($this->sections->where('is_visible', true)->map(fn (Section $section) => $section->body ?? $section->body_lv)->first(filled(...))) ?: "{$this->title}: {$artist}",
        };
    }

    public function menuLabel(): string
    {
        return $this->menu_title ?? $this->title;
    }

    /**
     * What the menu shows, in its order.
     *
     * @param  Builder<Page>  $query
     */
    #[Scope]
    protected function inMenu(Builder $query): void
    {
        $query->where(['is_in_menu' => true, 'is_visible' => true])->orderBy('position');
    }

    /**
     * @return list<string>
     */
    protected function reservedSlugs(): array
    {
        return ['admin', 'build', 'forgot-password', 'home', 'img', 'login', 'logout', 'portfolio', 'reset-password', 'sitemap', 'storage', 'up', 'user'];
    }

    /**
     * @return array{type: PageType::class, is_in_menu: 'boolean', is_visible: 'boolean'}
     */
    protected function casts(): array
    {
        return [
            'type' => PageType::class,
            'is_in_menu' => 'boolean',
            'is_visible' => 'boolean',
        ];
    }
}
