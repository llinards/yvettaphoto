<?php

namespace App\Providers;

use App\Models\Post;
use App\Models\Series;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());

        Relation::enforceMorphMap([
            'post' => Post::class,
            'series' => Series::class,
            'site' => Site::class,
            'user' => User::class,
        ]);
    }
}
