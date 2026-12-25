<?php

namespace App\Http\Controllers;

use App\Enums\PageType;
use App\Models\Page;
use App\Models\Post;
use App\Models\Site;
use App\Support\Language;
use App\Support\Seo\PageMeta;
use App\Support\Seo\StructuredData;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;

class NewsController extends Controller
{
    public function index(): View
    {
        $site = Site::current();
        $page = $this->page();
        $label = $page?->menuLabel() ?? 'News';

        return view('pages.news', [
            'meta' => new PageMeta($label, $page?->searchDescription(), schema: [
                (new StructuredData($site))->breadcrumbs([$label => route('news.index')]),
            ]),
            'site' => $site,
            'page' => $page,
            'years' => $this->published()->groupBy(fn (Post $post): string => $post->published_at->format('Y')),
        ]);
    }

    /**
     * A signed-in admin can also open hidden news.
     */
    public function show(Post $post): View
    {
        abort_unless($post->is_visible || auth()->check(), 404);

        $news = $this->published();
        $older = $news->filter(fn (Post $other): bool => $other->published_at < $post->published_at);

        $site = Site::current();
        $page = $this->page();
        $photos = $post->photos()->ready()->get();

        return view('pages.post', [
            'meta' => new PageMeta(
                $post->title,
                $post->searchDescription(),
                $photos->first(),
                'article',
                Language::of($post->title.' '.$post->body),
                (new StructuredData($site))->post($post, $photos, $page),
            ),
            'site' => $site,
            'page' => $page,
            'post' => $post,
            'photos' => $photos,
            'more' => $older->merge($news)->unique()->reject(fn (Post $other): bool => $other->is($post))->take(2),
        ]);
    }

    private function page(): ?Page
    {
        return Page::firstWhere('type', PageType::News);
    }

    /**
     * @return Collection<int, Post>
     */
    private function published(): Collection
    {
        return Post::published()->with(['photos' => fn ($photos) => $photos->ready()])->get();
    }
}
