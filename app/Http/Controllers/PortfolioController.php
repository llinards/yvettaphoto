<?php

namespace App\Http\Controllers;

use App\Models\Series;
use Illuminate\Contracts\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        return view('pages.portfolio', [
            'allSeries' => Series::with(['cover' => fn ($cover) => $cover->ready()])->orderByDesc('position')->get(),
        ]);
    }

    public function show(Series $series): View
    {
        return view('pages.series', [
            'series' => $series,
            'photos' => $series->photos()->ready()->get(),
        ]);
    }
}
