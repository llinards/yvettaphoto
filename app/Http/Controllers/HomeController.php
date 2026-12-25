<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Series;
use App\Models\Site;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $site = Site::current();

        return view('pages.home', [
            'site' => $site,
            'cover' => $site->cover()->ready()->first(),
            'newSeries' => Series::published()->with(['cover' => fn ($cover) => $cover->ready()])->take(3)->get(),
            'post' => Post::published()->first(),
        ]);
    }
}
