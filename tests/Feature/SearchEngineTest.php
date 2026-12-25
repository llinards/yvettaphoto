<?php

use App\Livewire\Admin\HomeEditor;
use App\Livewire\Admin\SeriesEditor;
use App\Models\Photo;
use App\Models\Post;
use App\Models\Series;
use App\Models\Site;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Testing\TestResponse;
use Livewire\Livewire;

use function Pest\Laravel\get;
use function Pest\Laravel\seed;

beforeEach(function () {
    fakePhotoDisks();
    seed(SiteContentSeeder::class);
    config(['app.url' => 'https://yvettaphoto.com']);
    Photo::factory()->for(Site::current(), 'model')->cover()->create(['file_name' => 'home.jpg']);

    $this->series = Series::factory()->create(['title' => 'Spring', 'description' => '<p>First <em>light</em> after winter</p>']);
    Photo::factory()->for($this->series, 'model')->count(2)->sequence(
        ['file_name' => 'spring.jpg', 'alt' => 'A birch at dawn', 'title' => 'Thaw', 'order_column' => 1],
        ['file_name' => 'melt.jpg', 'order_column' => 2],
    )->create();
    $this->post = Post::factory()->create(['title' => 'Exhibition in Riga', 'body' => '<p>Open until late</p>', 'published_at' => '2026-03-05 12:00:00']);
    Photo::factory()->for($this->post, 'model')->create(['file_name' => 'poster.jpg']);
});

function metaContent(TestResponse $response, string $name): ?string
{
    preg_match_all('~<meta (?:name|property)="'.preg_quote($name).'" content="([^"]*)">~', (string) $response->getContent(), $found);
    expect(count($found[1]))->toBeLessThanOrEqual(1);

    return isset($found[1][0]) ? html_entity_decode($found[1][0], ENT_QUOTES) : null;
}

/**
 * @return array<string, array<string, mixed>> What the page says about itself, by type.
 */
function structuredData(TestResponse $response): array
{
    preg_match('~<script type="application/ld\+json">(.*?)</script>~s', (string) $response->getContent(), $found);

    $data = json_decode($found[1], true, flags: JSON_THROW_ON_ERROR);
    expect($data['@context'])->toBe('https://schema.org');

    return collect($data['@graph'])->keyBy('@type')->all();
}

it('gives every page its own title, description, address and share image', function (string $path, string $title, string $description) {
    $response = get($path)->assertSuccessful();

    preg_match_all('~<title>(.*?)</title>~', (string) $response->getContent(), $titles);
    expect($titles[1])->toBe([$title]);
    expect(metaContent($response, 'description'))->toStartWith($description)->and(mb_strlen(metaContent($response, 'description')))->toBeLessThanOrEqual(165);
    expect(metaContent($response, 'og:description'))->toBe(metaContent($response, 'description'));
    expect(metaContent($response, 'og:image'))->toEndWith('-share.jpg');
    $response->assertSee('<link rel="canonical" href="https://yvettaphoto.com'.rtrim($path, '/').'">', false);
    expect(substr_count((string) $response->getContent(), '<h1'))->toBe(1);
    expect(structuredData($response))->not->toBeEmpty();
})->with([
    'home' => ['/', 'Iveta Lazdina | Latvian fine art photographer', 'Iveta Lazdina: Latvian fine art photographer working between'],
    'portfolio' => ['/portfolio', 'Portfolio | Iveta Lazdina', 'Photo series by Iveta Lazdina: Spring'],
    'series' => ['/portfolio/spring', 'Spring | Iveta Lazdina', 'First light after winter'],
    'news' => ['/news', 'News | Iveta Lazdina', 'Exhibitions, awards and publications of Iveta Lazdina. Latest: Exhibition in Riga.'],
    'news post' => ['/news/exhibition-in-riga', 'Exhibition in Riga | Iveta Lazdina', 'Open until late'],
    'purchase' => ['/purchase', 'Purchase | Iveta Lazdina', 'All images are printed'],
    'bio' => ['/bio', 'Bio | Iveta Lazdina', 'Iveta Lazdina is a Latvian fine art photographer'],
    'artist statement' => ['/artist-statement', 'Artist Statement | Iveta Lazdina', 'I am a Latvian fine art photographer'],
    'cv' => ['/cv', 'CV | Iveta Lazdina', 'CV'],
    'contact' => ['/contact-me', 'Contact Me | Iveta Lazdina', 'Write to Iveta Lazdina'],
]);

it('shares the page with its own photo', function () {
    expect(metaContent(get('/portfolio/spring'), 'og:image'))->toEndWith('/spring-share.jpg');
    expect(metaContent(get('/news/exhibition-in-riga'), 'og:image'))->toEndWith('/poster-share.jpg');

    Photo::factory()->for($this->series, 'model')->cover()->create(['file_name' => 'cover.jpg']);

    expect(metaContent(get('/portfolio/spring'), 'og:image'))->toEndWith('/cover-share.jpg');
});

it('uses the description the admin wrote and shows the automatic one in the empty field', function () {
    $editor = Livewire::test(SeriesEditor::class, ['series' => $this->series->refresh()])->assertSee('placeholder="First light after winter"', false);

    $editor->set('search_description', 'Birches in fog')->call('save');
    Livewire::test(HomeEditor::class)->set('search_description', 'Photo art from Latvia')->set('siteTexts.profession', 'Photo artist')->call('save');

    expect(metaContent(get('/portfolio/spring'), 'description'))->toBe('Birches in fog');
    expect(metaContent(get('/')->assertSee('<title>Iveta Lazdina | Photo artist</title>', false), 'description'))->toBe('Photo art from Latvia');
});

it('tells Google who made each photo, what it shows and where to ask for a licence', function () {
    $gallery = structuredData(get('/portfolio/spring'))['ImageGallery'];

    expect($gallery['creator']['name'])->toBe('Iveta Lazdina');
    expect($gallery['image'])->toHaveCount(2)
        ->and($gallery['image'][0])->toMatchArray([
            'name' => 'Thaw',
            'description' => 'A birch at dawn',
            'creditText' => 'Iveta Lazdina',
            'copyrightNotice' => '© Iveta Lazdina',
            'license' => url('purchase'),
            'acquireLicensePage' => url('purchase'),
        ])
        ->and($gallery['image'][0]['contentUrl'])->toEndWith('/spring-1600.webp');
});

it('describes the artist, news and the way back to the home page', function () {
    expect(structuredData(get('/'))['Person'])->toMatchArray(['name' => 'Iveta Lazdina', 'sameAs' => array_column(Site::current()->links, 'url')]);

    $data = structuredData(get('/news/exhibition-in-riga'));
    expect($data['NewsArticle'])->headline->toBe('Exhibition in Riga')->datePublished->toStartWith('2026-03-05')->inLanguage->toBe('en');
    expect(array_column($data['BreadcrumbList']['itemListElement'], 'name'))->toBe(['Iveta Lazdina', 'News', 'Exhibition in Riga']);
});

it('cannot be broken out of by a text that contains code', function () {
    $this->series->update(['title' => '</script><script>alert(1)</script>']);

    get('/portfolio/spring')->assertDontSee('<script>alert(1)', false);
});

it('gives a photo without a description the name of its series', function () {
    get('/portfolio/spring')->assertSee('alt="A birch at dawn"', false)->assertSee('alt="Spring, photo 2"', false);
});

it('marks only the Latvian paragraphs of a text as Latvian', function () {
    Post::factory()->create(['title' => 'Izstāde Ieriķu stacijā', 'body' => '<p>Tas ir vizuālais stāsts par redzamo un nojaušamo</p><p>From September to October at the station</p>']);

    $response = get('/news/izstade-ieriku-stacija')->assertSeeInOrder(['<h1', 'lang="lv"', '>Izstāde', '<p lang="lv">Tas ir', '<p>From September'], false);

    expect(metaContent($response, 'og:locale'))->toBe('lv_LV');
    expect(metaContent(get('/portfolio/spring')->assertDontSee('lang="lv"', false), 'og:locale'))->toBe('en_GB');
});

it('keeps links to this site in the same tab and opens other sites in a new one', function () {
    $this->post->update(['body' => '<p><a target="_blank" href="https://www.yvettaphoto.com/portfolio/spring">Series</a> <a href="https://example.com/a?b=1&amp;c=2">Gallery</a> <a href="mailto:info@example.com">Mail</a></p>']);

    get('/news/exhibition-in-riga')
        ->assertSee('<a href="/portfolio/spring" wire:navigate.hover>Series</a>', false)
        ->assertSee('<a href="https://example.com/a?b=1&amp;c=2" target="_blank" rel="noopener">Gallery</a>', false)
        ->assertSee('<a data-mailto="'.base64_encode('info@example.com').'">Mail</a>', false);
});

it('lists every visible page with its photos in the sitemap', function () {
    $hidden = Series::factory()->create(['is_visible' => false]);

    $response = get('/sitemap.xml')->assertSuccessful()->assertHeader('Content-Type', 'application/xml');

    $sitemap = simplexml_load_string((string) $response->getContent());
    $addresses = array_map(strval(...), $sitemap->xpath('//*[local-name()="url"]/*[local-name()="loc"]'));
    expect($addresses)->toContain(route('home'), url('bio'), route('portfolio.show', $this->series), route('news.show', $this->post))
        ->not->toContain(route('portfolio.show', $hidden))
        ->and($addresses)->toBe(array_unique($addresses));
    $response->assertSee('/spring-1600.webp</image:loc>', false);
});

it('points search engines to the sitemap', function () {
    get('/robots.txt')->assertSuccessful()->assertSee('Sitemap: '.route('sitemap'));
});

it('keeps every copy except the live site out of search engines', function () {
    get('/')->assertHeader('X-Robots-Tag', 'noindex, nofollow');

    app()->detectEnvironment(fn (): string => 'production');

    get('/')->assertHeaderMissing('X-Robots-Tag');
});

it('keeps the not found page out of search engines', function () {
    expect(metaContent(get('/no-such-page')->assertNotFound(), 'robots'))->toBe('noindex');
});
