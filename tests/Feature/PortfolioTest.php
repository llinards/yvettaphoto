<?php

use App\Models\Photo;
use App\Models\Series;

use function Pest\Laravel\get;

it('lists the newest series first', function () {
    Series::factory()->count(3)->sequence(
        ['title' => 'Oldest series'],
        ['title' => 'Middle series'],
        ['title' => 'Newest series'],
    )->create();

    $response = get('/portfolio');

    $response->assertSuccessful()->assertSeeTextInOrder(['Newest series', 'Middle series', 'Oldest series']);
});

it('says so when there are no series', function () {
    get('/portfolio')->assertSuccessful()->assertSeeText('At the moment portfolio section is empty.');
});

it('shows a series with its text and only its own photos in order', function () {
    $series = Series::factory()->create(['title' => 'Spring', 'description' => '<p>First <em>light</em></p>']);
    Photo::factory()->for($series, 'model')->count(2)->sequence(
        ['file_name' => 'second.jpg', 'title' => 'Thaw', 'order_column' => 2],
        ['file_name' => 'first.jpg', 'alt' => 'A birch at dawn', 'order_column' => 1],
    )->create();
    Photo::factory()->create(['file_name' => 'other-series.jpg']);

    $response = get('/portfolio/spring');

    $response->assertSuccessful()
        ->assertSee('<p>First <em>light</em></p>', false)
        ->assertSeeInOrder(['first-1600.webp', 'A birch at dawn', 'second-1600.webp', 'Thaw'])
        ->assertDontSee('other-series');
});

it('hides photos that are still being processed', function () {
    $photo = Photo::factory()->processing()->create(['file_name' => 'unfinished.jpg']);

    get(route('portfolio.show', $photo->model))->assertSuccessful()->assertDontSee('unfinished')->assertDontSee('apstrādāta');
});

it('leads from each series to the next one and from the last to the first', function () {
    Series::factory()->count(3)->sequence(['title' => 'Winter'], ['title' => 'Spring'], ['title' => 'Summer'])->create();
    Series::factory()->create(['title' => 'Draft', 'is_visible' => false]);

    get('/portfolio/summer')->assertSeeInOrder(['Next series', 'Spring']);
    get('/portfolio/winter')->assertSeeInOrder(['Next series', 'Summer'])->assertDontSee('Draft');
});

it('leaves out the next series when there is only one', function () {
    $series = Series::factory()->create();

    get(route('portfolio.show', $series))->assertSuccessful()->assertDontSee('Next series');
});

it('shows the not found page for an unknown series', function () {
    get('/portfolio/unknown')->assertNotFound();
});
