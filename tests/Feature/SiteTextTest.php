<?php

use App\Enums\SiteText;
use App\Livewire\Admin\HomeEditor;
use App\Livewire\Admin\PageEditor;
use App\Livewire\Admin\SettingsEditor;
use App\Livewire\ContactForm;
use App\Models\Page;
use App\Models\Post;
use App\Models\Series;
use App\Models\Site;
use Database\Seeders\SiteContentSeeder;
use Livewire\Livewire;

use function Pest\Laravel\get;
use function Pest\Laravel\seed;

beforeEach(function () {
    fakePhotoDisks();
    seed(SiteContentSeeder::class);
    signIn();
});

it('shows visitors the changed words of the home page', function () {
    Series::factory()->create();
    Post::factory()->create();

    Livewire::test(HomeEditor::class)
        ->set('siteTexts', ['new_series' => 'Recent work', 'all_series' => 'The whole portfolio', 'latest_news' => 'Exhibitions'])
        ->call('save')
        ->assertHasNoErrors();

    get('/')->assertSeeInOrder(['Recent work', 'The whole portfolio', 'Exhibitions'])->assertDontSee('Latest news');
});

it('shows visitors the changed words of the contact form and the series pages', function () {
    Series::factory()->count(2)->create();

    Livewire::test(PageEditor::class, ['page' => Page::firstWhere('slug', 'contact-me')])->set('siteTexts.contact_send', 'Send to Iveta')->set('siteTexts.contact_or', 'or write here')->call('save');
    Livewire::test(PageEditor::class, ['page' => Page::firstWhere('slug', 'portfolio')])->set('siteTexts.next_series', 'Keep looking')->call('save');

    Livewire::test(ContactForm::class)->assertSee('Send to Iveta');
    get('/contact-me')->assertSee('or write here');
    get(route('portfolio.show', Series::first()))->assertSee('Keep looking');
});

it('shows the changed words on the not found page', function () {
    Livewire::test(SettingsEditor::class)->set('siteTexts.not_found_title', 'Nothing here')->call('save');

    get('/no-such-page')->assertNotFound()->assertSee('Nothing here');
});

it('goes back to the default when a word is emptied', function () {
    Site::current()->update(['texts' => ['latest_news' => 'Exhibitions', 'contact_send' => 'Go']]);

    Livewire::test(HomeEditor::class)
        ->assertSet('siteTexts.latest_news', 'Exhibitions')
        ->set('siteTexts.latest_news', ' ')
        ->call('save')
        ->assertSet('siteTexts.latest_news', 'Latest news');

    expect(Site::current())->text(SiteText::LatestNews)->toBe('Latest news')->texts->toBe(['contact_send' => 'Go']);
});
