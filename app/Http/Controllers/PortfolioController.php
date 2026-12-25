<?php

namespace App\Http\Controllers;

use App\Enums\PageType;
use App\Models\Page;
use App\Models\Series;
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

        return view('pages.series', [
            'series' => $series,
            'photos' => $series->photos()->ready()->get(),
        ]);
    }
}
