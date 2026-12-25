<?php

namespace App\Http\Controllers;

use App\Enums\PageType;
use App\Models\Page;
use App\Models\Site;
use Illuminate\Contracts\View\View;

/**
 * The pages the admin builds from sections. A signed-in admin can also open hidden ones.
 */
class PageController extends Controller
{
    public function __invoke(Page $page): View
    {
        abort_unless($page->type->hasSections() && ($page->is_visible || auth()->check()), 404);

        return view($page->type === PageType::Contact ? 'pages.contact-me' : 'pages.page', [
            'page' => $page,
            'contactEmail' => Site::current()->contact_email,
            'sections' => $page->sections()->where('is_visible', true)->with(['cover' => fn ($photo) => $photo->ready()])->get(),
        ]);
    }
}
