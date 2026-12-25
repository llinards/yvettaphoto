<?php

namespace App\Http\Controllers;

use App\Enums\PageType;
use App\Models\Page;
use App\Models\Series;
use App\Models\Site;
use App\Support\Photos\Hang;
use Illuminate\Contracts\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        return view('pages.portfolio', [
            'page' => Page::firstWhere('type', PageType::Portfolio),
            'allSeries' => Series::published()->with(['cover' => fn ($cover) => $cover->ready()])->get(),
        ]);
    }

    /**
     * A signed-in admin can also open a hidden series.
     */
    public function show(Series $series): View
    {
        abort_unless($series->is_visible || auth()->check(), 404);

        $photos = $series->photos()->ready()->get();

        return view('pages.series', [
            'site' => Site::current(),
            'series' => $series,
            'opener' => $photos->first(),
            'rows' => Hang::rows($photos->skip(1)->values()),
            'photos' => $photos,
            'next' => $this->seriesAfter($series),
        ]);
    }

    /**
     * The next one in the portfolio's order, starting over after the last.
     */
    private function seriesAfter(Series $series): ?Series
    {
        $others = Series::published()->whereKeyNot($series->id)->with(['cover' => fn ($cover) => $cover->ready()]);

        return $others->clone()->where('position', '<', $series->position)->first() ?? $others->first();
    }
}
