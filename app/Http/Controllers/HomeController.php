<?php

namespace App\Http\Controllers;

use App\Enums\SiteText;
use App\Models\Post;
use App\Models\Series;
use App\Models\Site;
use App\Support\Seo\PageMeta;
use App\Support\Seo\StructuredData;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $site = Site::current();

        $cover = $site->cover()->ready()->first();

        return view('pages.home', [
            'meta' => new PageMeta($site->text(SiteText::Profession), $site->searchDescription(), $cover, schema: (new StructuredData($site))->home($cover)),
            'site' => $site,
            'cover' => $cover,
            'newSeries' => Series::published()->with(['cover' => fn ($cover) => $cover->ready()])->take(3)->get(),
            'post' => Post::published()->first(),
        ]);
    }
}
