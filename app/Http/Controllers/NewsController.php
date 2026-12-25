<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;

class NewsController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.news', [
            'posts' => Post::with(['photos' => fn ($photos) => $photos->ready()])->latest('published_at')->get(),
        ]);
    }
}
