<?php

use function Pest\Laravel\get;

it('opens every public page', function (string $url, string $heading) {
    get($url)->assertSuccessful()->assertSeeText($heading);
})->with([
    'home' => ['/', 'Portfolio'],
    'portfolio' => ['/portfolio', 'Portfolio'],
    'news' => ['/news', 'news'],
    'purchase' => ['/purchase', 'Prints'],
    'bio' => ['/bio', 'Iveta Lazdina is a Latvian fine art photographer'],
    'artist statement' => ['/artist-statement', 'The Artist Statement'],
    'cv' => ['/cv', 'No CV content found.'],
    'contact me' => ['/contact-me', 'info@yvettaphoto.com'],
]);

it('shows the not found page for an unknown address', function () {
    get('/no-such-page')->assertNotFound();
});
