<?php

namespace App\Http\Controllers;

use App\Enums\PageType;
use App\Models\Page;
use App\Models\Post;
use App\Models\Site;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;

class NewsController extends Controller
{
    public function index(): View
    {
        return view('pages.news', [
            'site' => Site::current(),
            'page' => $this->page(),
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

        return view('pages.post', [
            'site' => Site::current(),
            'page' => $this->page(),
            'post' => $post,
            'photos' => $post->photos()->ready()->get(),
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
