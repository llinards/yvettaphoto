<?php

use App\Models\Category;
use App\Models\CategoryImage;

use function Pest\Laravel\get;

it('lists the newest series first', function () {
    Category::factory()->count(3)->sequence(
        ['name' => 'Middle series', 'created_at' => now()->subDays(2)],
        ['name' => 'Oldest series', 'created_at' => now()->subDays(3)],
        ['name' => 'Newest series', 'created_at' => now()->subDay()],
    )->create();

    $response = get('/portfolio');

    $response->assertSuccessful()->assertSeeTextInOrder(['Newest series', 'Middle series', 'Oldest series']);
});

it('says so when there are no series', function () {
    get('/portfolio')->assertSuccessful()->assertSeeText('At the moment portfolio section is empty.');
});

it('shows a series with its text and only its own photos in upload order', function () {
    $series = Category::factory()->create(['name' => 'Spring', 'category_slug' => 'spring', 'description' => '<p>First <em>light</em></p>']);
    CategoryImage::factory()->for($series)->count(2)->sequence(
        ['image_name' => 'first.jpg', 'alt_attribute' => 'A birch at dawn'],
        ['image_name' => 'second.jpg', 'title' => 'Thaw'],
    )->create();
    CategoryImage::factory()->create(['image_name' => 'other-series.jpg']);

    $response = get('/portfolio/spring');

    $response->assertSuccessful()
        ->assertSee('<p>First <em>light</em></p>', false)
        ->assertSeeInOrder(['storage/uploads/spring/first.jpg', 'A birch at dawn', 'storage/uploads/spring/second.jpg', 'Thaw'])
        ->assertDontSee('other-series.jpg');
});

it('shows the not found page for an unknown series', function () {
    get('/portfolio/unknown')->assertNotFound();
});
