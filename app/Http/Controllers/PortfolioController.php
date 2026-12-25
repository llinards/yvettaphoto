<?php

namespace App\Http\Controllers;

use App\Enums\PageType;
use App\Models\Page;
use App\Models\Series;
use App\Models\Site;
use App\Support\Photos\Hang;
use App\Support\Seo\PageMeta;
use App\Support\Seo\StructuredData;
use Illuminate\Contracts\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $page = $this->page();
        $allSeries = Series::published()->with(['cover' => fn ($cover) => $cover->ready()])->get();

        return view('pages.portfolio', [
            'meta' => new PageMeta(
                $page?->menuLabel() ?? 'Portfolio',
                $page?->searchDescription(),
                $allSeries->first()?->cover,
                schema: (new StructuredData(Site::current()))->portfolio($page, $allSeries),
            ),
            'page' => $page,
            'allSeries' => $allSeries,
        ]);
    }

    /**
     * A signed-in admin can also open a hidden series.
     */
    public function show(Series $series): View
    {
        abort_unless($series->is_visible || auth()->check(), 404);

        $site = Site::current();
        $photos = $series->photos()->ready()->get();

        return view('pages.series', [
            'meta' => new PageMeta(
                $series->fullTitle(),
                $series->searchDescription(),
                $series->cover()->ready()->first() ?? $photos->first(),
                schema: (new StructuredData($site))->series($series, $photos, $this->page()),
            ),
            'site' => $site,
            'series' => $series,
            'opener' => $photos->first(),
            'rows' => Hang::rows($photos->skip(1)->values()),
            'photos' => $photos,
            'next' => $this->seriesAfter($series),
        ]);
    }

    private function page(): ?Page
    {
        return Page::firstWhere('type', PageType::Portfolio);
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
