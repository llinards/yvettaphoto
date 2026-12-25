<?php

namespace App\Http\Controllers\Preview;

use App\Enums\PageType;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Post;
use App\Models\Series;
use App\Models\Site;
use App\Support\Photos\Hang;
use Illuminate\Contracts\View\View;

/**
 * The new design, only reachable on a developer's machine until it is agreed.
 */
class PreviewController extends Controller
{
    public function home(): View
    {
        $site = Site::current();

        return view('preview.home', [
            'site' => $site,
            'cover' => $site->cover()->ready()->first(),
            'allSeries' => Series::published()->with(['cover' => fn ($cover) => $cover->ready()])->take(3)->get(),
            'seriesCount' => Series::published()->count(),
            'post' => Post::published()->first(),
        ]);
    }

    public function portfolio(): View
    {
        return view('preview.portfolio', [
            'page' => Page::firstWhere('type', PageType::Portfolio),
            'allSeries' => Series::published()->with(['cover' => fn ($cover) => $cover->ready()])->get(),
        ]);
    }

    public function series(Series $series): View
    {
        abort_unless($series->is_visible || auth()->check(), 404);

        $photos = $series->photos()->ready()->get();

        return view('preview.series', [
            'series' => $series,
            'opener' => $photos->first(),
            'rows' => Hang::rows($photos->skip(1)->values()),
            'photos' => $photos,
            'next' => Series::published()->with('cover')->where('position', '<', $series->position)->first()
                ?? Series::published()->with('cover')->first(),
        ]);
    }
}
