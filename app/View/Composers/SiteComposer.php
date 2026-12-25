<?php

namespace App\View\Composers;

use App\Models\Page;
use App\Models\Site;
use Illuminate\Contracts\View\View;

/**
 * Gives the public layout what every page shows: the logo, menu, colours and footer.
 */
class SiteComposer
{
    public function compose(View $view): void
    {
        $view->with([
            'site' => Site::current()->load(['logo' => fn ($logo) => $logo->ready(), 'cover' => fn ($cover) => $cover->ready()]),
            'menu' => Page::inMenu()->get(),
        ]);
    }
}
