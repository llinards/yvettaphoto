<?php

use App\Mail\Contact;
use App\Models\Photo;
use App\Models\Post;
use App\Models\Series;
use Illuminate\Support\Facades\Mail;

/**
 * Two series, "Spring" with four photos and "Winter", the newest.
 */
function portfolioWithPhotos(): void
{
    $spring = Series::factory()->create(['title' => 'Spring', 'description' => '<p>First light</p>']);
    $winter = Series::factory()->create(['title' => 'Winter']);

    foreach ([$spring, $winter] as $series) {
        Photo::factory()->for($series, 'model')->cover()->create(['alt' => "Cover of {$series->title}"]);
        Photo::factory()->for($series, 'model')->count(4)->sequence(['title' => 'Thaw'], ['title' => 'Bud'], ['title' => 'Leaf'], ['title' => null])->create(['alt' => 'Birches']);
    }

    $post = Post::factory()->create(['title' => 'Exhibition in Riga']);
    Photo::factory()->for($post, 'model')->count(3)->create(['alt' => 'The hall']);
}

it('fits every page on every screen without errors', function (int $width, int $height) {
    portfolioWithPhotos();

    foreach (['/', '/portfolio', '/portfolio/spring', '/news', '/news/exhibition-in-riga', '/purchase', '/bio', '/artist-statement', '/cv', '/contact-me'] as $url) {
        visit($url)->resize($width, $height)
            ->assertScript('document.documentElement.scrollWidth <= innerWidth')
            ->assertNoJavaScriptErrors()
            ->assertNoAccessibilityIssues();
    }
})->with([
    'phone' => [390, 844],
    'tablet' => [820, 1180],
    'desktop' => [1440, 900],
]);

it('switches pages without a reload and goes back to the same place', function () {
    portfolioWithPhotos();

    $page = visit('/portfolio')->resize(1280, 800);
    $page->script('window.stillHere = true');
    $page->script('scrollTo(0, 400)');

    $page->click('Spring')
        ->assertPathIs('/portfolio/spring')
        ->assertTitleContains('Spring')
        ->assertSee('First light')
        ->assertScript('scrollY', 0)
        ->assertScript('window.stillHere', true);

    $page->script('history.back()');

    $page->assertPathIs('/portfolio')
        ->assertDontSee('First light')
        ->assertScript('scrollY', 400)
        ->assertScript('window.stillHere', true)
        ->assertNoJavaScriptErrors();
});

it('opens photos full screen, also after switching pages', function () {
    portfolioWithPhotos();

    $page = visit('/portfolio/winter')->resize(1280, 800)
        ->click('nav[aria-label="Next series"] a')
        ->assertSee('First light')
        ->click('[aria-label="View photo 2 full screen"]')
        ->assertSeeIn('[data-counter]', '2 / 4')
        ->click('[aria-label="Next photo"]')
        ->assertSeeIn('[data-counter]', '3 / 4')
        ->keys('[data-viewer]', 'ArrowLeft')
        ->assertSeeIn('[data-counter]', '2 / 4');

    $page->keys('[data-viewer]', 'Escape')->assertScript('document.querySelector("dialog").open', false)->assertNoJavaScriptErrors();
});

it('opens the menu on a phone and closes it on the next page', function () {
    visit('/')->resize(390, 844)
        ->click('[aria-label="Open menu"]')
        ->click('#menu a[href$="/bio"]')
        ->assertPathIs('/bio')
        ->assertScript('document.querySelector("#menu").matches(":popover-open")', false)
        ->assertSee('Iveta Lazdina is a Latvian fine art photographer')
        ->assertNoJavaScriptErrors();
});

it('unfolds the text behind a button', function () {
    $page = visit('/bio')->assertDontSee('Expo 2000 in Hannover. The image reflected');

    $page->click('Read more')->assertSee('The image reflected an early interest')->assertNoJavaScriptErrors();
});

it('sends a message and thanks the visitor without leaving the page', function () {
    Mail::fake();
    config(['honeypot.amount_of_seconds' => 0]);

    visit('/')->resize(1280, 800)
        ->click('header > nav a[href$="/contact-me"]')
        ->assertPathIs('/contact-me')
        ->assertSeeIn('main a[data-mailto]', 'info@yvettaphoto.com')
        ->assertAttribute('main a[data-mailto]', 'href', 'mailto:info@yvettaphoto.com')
        ->click('Send')
        ->assertSee('Please write your name.')
        ->assertVisible('[data-or]')
        ->type('#contact-name', 'Anna Berzina')
        ->type('#contact-email', 'anna@example.com')
        ->type('#contact-message', 'Is "Uncontrolled" available as a print?')
        ->click('Send')
        ->assertSee('Thank you! Your message has been sent.')
        ->assertMissing('[data-or]')
        ->assertNoJavaScriptErrors();

    Mail::assertSent(Contact::class, fn (Contact $mail) => $mail->hasTo('info@yvettaphoto.com') && $mail->email === 'anna@example.com');
});
