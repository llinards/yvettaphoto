<?php

namespace App\Http\Controllers;

use App\Enums\PageType;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Contracts\View\View;

class NewsController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.news', [
            'page' => Page::firstWhere('type', PageType::News),
            'posts' => Post::published()->with(['photos' => fn ($photos) => $photos->ready()])->get(),
        ]);
    }
}
