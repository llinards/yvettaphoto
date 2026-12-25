<?php

namespace App\Models;

use App\Enums\PageType;
use App\Models\Concerns\HasFixedSlug;
use App\Models\Concerns\HasPosition;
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
    use HasFactory, HasFixedSlug, HasPosition;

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
        return ['admin', 'build', 'forgot-password', 'home', 'img', 'login', 'logout', 'portfolio', 'preview', 'reset-password', 'send-email', 'sitemap', 'storage', 'up', 'user'];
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
