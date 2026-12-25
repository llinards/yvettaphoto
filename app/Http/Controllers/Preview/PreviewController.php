<?php

namespace App\Http\Controllers\Preview;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Series;
use App\Models\Site;
use App\Support\Photos\Hang;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;

/**
 * The new design, only reachable on a developer's machine until it is agreed.
 */
class PreviewController extends Controller
{
    public function home(): View
    {
        return view('preview.home', [
            'cover' => Site::current()->cover()->ready()->first(),
            'allSeries' => Series::with(['cover' => fn ($cover) => $cover->ready()])->orderByDesc('position')->take(3)->get(),
            'seriesCount' => Series::count(),
            'post' => Post::latest('published_at')->first(),
        ]);
    }

    public function portfolio(): View
    {
        return view('preview.portfolio', [
            'allSeries' => Series::with(['cover' => fn ($cover) => $cover->ready()])->orderByDesc('position')->get(),
        ]);
    }

    public function series(Series $series): View
    {
        $photos = $series->photos()->ready()->get();
        $text = Str::replace(['&nbsp;', "\u{A0}"], ' ', (string) $series->description);
        [$english, $latvian] = array_pad((array) preg_split('~<p>\s*LV\s*</p>~u', $text, 2), 2, null);

        return view('preview.series', [
            'series' => $series,
            'opener' => $photos->first(),
            'rows' => Hang::rows($photos->skip(1)->values()),
            'photos' => $photos,
            'english' => $english,
            'latvian' => $latvian,
            'next' => Series::with('cover')->where('position', '<', $series->position)->orderByDesc('position')->first()
                ?? Series::with('cover')->orderByDesc('position')->first(),
        ]);
    }
}
