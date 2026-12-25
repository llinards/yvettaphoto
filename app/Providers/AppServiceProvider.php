<?php

namespace App\Providers;

use App\Models\Page;
use App\Models\Post;
use App\Models\Section;
use App\Models\Series;
use App\Models\Site;
use App\Models\User;
use App\View\Composers\SiteComposer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Laravel Cloud replaces the photo disks with buckets that keep quiet when a file could not be stored.
     */
    public function register(): void
    {
        config(['filesystems.disks.originals.throw' => true, 'filesystems.disks.photos.throw' => true]);
    }

    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());

        Relation::enforceMorphMap([
            'page' => Page::class,
            'post' => Post::class,
            'section' => Section::class,
            'series' => Series::class,
            'site' => Site::class,
            'user' => User::class,
        ]);

        View::composer('components.site.layout', SiteComposer::class);
    }
}
