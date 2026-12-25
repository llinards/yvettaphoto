<?php

namespace App\Support\Seo;

use App\Models\Page;
use App\Models\Photo;
use App\Models\Post;
use App\Models\Series;
use App\Models\Site;
use App\Support\Language;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Describes the pages in schema.org terms: who the artist is, which photos belong together and who may use them.
 */
final readonly class StructuredData
{
    public function __construct(private Site $site) {}

    /**
     * @return list<array<string, mixed>>
     */
    public function home(?Photo $cover): array
    {
        return [
            [
                '@type' => 'WebSite',
                '@id' => route('home').'#website',
                'url' => route('home'),
                'name' => $this->site->name,
                'alternateName' => config('app.name'),
                'publisher' => ['@id' => $this->artist()['@id']],
            ],
            array_filter([
                ...$this->artist(),
                'jobTitle' => 'Fine art photographer',
                'description' => $this->site->searchDescription(),
                'image' => $cover?->shareUrl(),
                'sameAs' => array_column($this->site->links ?? [], 'url'),
            ]),
        ];
    }

    /**
     * @param  Collection<int, Series>  $allSeries
     * @return list<array<string, mixed>>
     */
    public function portfolio(?Page $page, Collection $allSeries): array
    {
        return [
            [
                '@type' => 'CollectionPage',
                'url' => route('portfolio.index'),
                'name' => $page->title ?? 'Portfolio',
                'mainEntity' => [
                    '@type' => 'ItemList',
                    'itemListElement' => $allSeries->values()->map(fn (Series $series, int $index): array => [
                        '@type' => 'ListItem',
                        'position' => $index + 1,
                        'name' => $series->fullTitle(),
                        'url' => route('portfolio.show', $series),
                    ])->all(),
                ],
            ],
            $this->breadcrumbs([$page?->menuLabel() ?? 'Portfolio' => route('portfolio.index')]),
        ];
    }

    /**
     * @param  Collection<int, Photo>  $photos
     * @return list<array<string, mixed>>
     */
    public function series(Series $series, Collection $photos, ?Page $portfolio): array
    {
        $licence = Page::query()->where(['slug' => 'purchase', 'is_visible' => true])->first()?->url();

        return [
            [
                '@type' => 'ImageGallery',
                'url' => route('portfolio.show', $series),
                'name' => $series->fullTitle(),
                'description' => $series->searchDescription(),
                'creator' => $this->artist(),
                'image' => $photos->map(fn (Photo $photo): array => $this->photo($photo, $licence))->values()->all(),
            ],
            $this->breadcrumbs([
                $portfolio?->menuLabel() ?? 'Portfolio' => route('portfolio.index'),
                $series->fullTitle() => route('portfolio.show', $series),
            ]),
        ];
    }

    /**
     * @param  Collection<int, Photo>  $photos
     * @return list<array<string, mixed>>
     */
    public function post(Post $post, Collection $photos, ?Page $news): array
    {
        return [
            array_filter([
                '@type' => 'NewsArticle',
                'mainEntityOfPage' => route('news.show', $post),
                'headline' => Str::limit($post->title, 110),
                'description' => $post->searchDescription(),
                'image' => $photos->map(fn (Photo $photo): string => $photo->webUrl())->values()->all(),
                'datePublished' => $post->published_at->toIso8601String(),
                'dateModified' => $post->updated_at?->max($post->published_at)->toIso8601String(),
                'inLanguage' => Language::of($post->title.' '.$post->body),
                'author' => $this->artist(),
            ]),
            $this->breadcrumbs([
                $news?->menuLabel() ?? 'News' => route('news.index'),
                $post->title => route('news.show', $post),
            ]),
        ];
    }

    /**
     * @param  array<string, string>  $trail  Addresses by name, from the page below the home page to the current one.
     * @return array<string, mixed>
     */
    public function breadcrumbs(array $trail): array
    {
        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect([$this->site->name => route('home'), ...$trail])
                ->map(fn (string $url, string $name): array => ['name' => $name, 'item' => $url])
                ->values()
                ->map(fn (array $step, int $index): array => ['@type' => 'ListItem', 'position' => $index + 1, ...$step])
                ->all(),
        ];
    }

    /**
     * Google Images shows the creator and where to ask for a licence.
     *
     * @return array<string, mixed>
     */
    private function photo(Photo $photo, ?string $licence): array
    {
        return array_filter([
            '@type' => 'ImageObject',
            'contentUrl' => $photo->webUrl(),
            'name' => $photo->title,
            'description' => $photo->alt,
            'width' => $photo->width,
            'height' => $photo->height,
            'creator' => $this->artist(),
            'creditText' => $this->site->name,
            'copyrightNotice' => "© {$this->site->name}",
            'license' => $licence,
            'acquireLicensePage' => $licence,
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function artist(): array
    {
        return [
            '@type' => 'Person',
            '@id' => route('home').'#artist',
            'name' => $this->site->name,
            'url' => route('home'),
        ];
    }
}
