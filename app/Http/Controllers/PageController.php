<?php

namespace App\Http\Controllers;

use App\Enums\PageType;
use App\Enums\SectionType;
use App\Models\Page;
use App\Models\Section;
use App\Models\Site;
use App\Support\Seo\PageMeta;
use App\Support\Seo\StructuredData;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

/**
 * The pages the admin builds from sections. A signed-in admin can also open hidden ones.
 */
class PageController extends Controller
{
    public function __invoke(Page $page): View
    {
        abort_unless($page->type->hasSections() && ($page->is_visible || auth()->check()), 404);

        $sections = $page->sections()->where('is_visible', true)->with(['cover' => fn ($photo) => $photo->ready()])->get();

        $site = Site::current();

        return view($page->type === PageType::Contact ? 'pages.contact' : 'pages.page', [
            'meta' => new PageMeta(
                $page->menuLabel(),
                $page->searchDescription(),
                $sections->pluck('cover')->first(filled(...)),
                schema: [(new StructuredData($site))->breadcrumbs([$page->menuLabel() => $page->url()])],
            ),
            'site' => $site,
            'page' => $page,
            'rows' => $this->rows($sections),
        ]);
    }

    /**
     * An image and the text right after it share a row, every other section has its own.
     *
     * @param  Collection<int, Section>  $sections
     * @return Collection<int, Collection<int, Section>>
     */
    private function rows(Collection $sections): Collection
    {
        return $sections->chunkWhile(fn (Section $section, int $key, Collection $row): bool => $section->type === SectionType::Text
            && $row->count() === 1
            && $row->first()?->type === SectionType::Image
            && $row->first()->cover !== null)->map->values()->values();
    }
}
