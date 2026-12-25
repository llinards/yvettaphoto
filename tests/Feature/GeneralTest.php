<?php

use Database\Seeders\SiteContentSeeder;

use function Pest\Laravel\get;
use function Pest\Laravel\seed;

beforeEach(function () {
    fakePhotoDisks();
    seed(SiteContentSeeder::class);
});

it('opens every public page', function (string $url, string $heading) {
    get($url)->assertSuccessful()->assertSeeText($heading);
})->with([
    'home' => ['/', 'Portfolio'],
    'portfolio' => ['/portfolio', 'Portfolio'],
    'news' => ['/news', 'News'],
    'purchase' => ['/purchase', 'Prints'],
    'bio' => ['/bio', 'Iveta Lazdina is a Latvian fine art photographer'],
    'artist statement' => ['/artist-statement', 'The Artist Statement'],
    'cv' => ['/cv', 'CV'],
    'contact me' => ['/contact-me', 'info [at] yvettaphoto.com'],
]);

it('shows the not found page with the menu for an unknown address', function () {
    get('/no-such-page')->assertNotFound()->assertSeeText('Page not found')->assertSee(url('contact-me'));
});

it('counts visits only when the analytics id is set', function () {
    get('/')->assertDontSee('googletagmanager');

    config(['services.google_analytics.id' => 'G-TEST']);

    get('/')->assertSee('https://www.googletagmanager.com/gtag/js?id=G-TEST', false);
});
