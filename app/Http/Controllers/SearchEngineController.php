<?php

namespace App\Http\Controllers;

use App\Enums\PageType;
use App\Models\Page;
use App\Models\Post;
use App\Models\Series;
use Illuminate\Http\Response;

/**
 * Tells search engines which pages exist. Copies of the site, such as staging, are hidden by KeepOutOfSearch.
 */
class SearchEngineController extends Controller
{
    public function robots(): Response
    {
        return response("User-agent: *\nDisallow:\n\nSitemap: ".route('sitemap')."\n")->header('Content-Type', 'text/plain');
    }

    public function sitemap(): Response
    {
        $withPhotos = ['photos' => fn ($photos) => $photos->ready()];

        $sitemap = view('sitemap', [
            'pages' => Page::where('is_visible', true)->orderBy('position')->get()
                ->reject(fn (Page $page): bool => $page->type === PageType::Home),
            'allSeries' => Series::published()->with($withPhotos)->get(),
            'posts' => Post::published()->with($withPhotos)->get(),
        ])->render();

        // Blade would read the opening of this line as PHP code.
        return response('<?xml version="1.0" encoding="UTF-8"?>'."\n".$sitemap)->header('Content-Type', 'application/xml');
    }
}
