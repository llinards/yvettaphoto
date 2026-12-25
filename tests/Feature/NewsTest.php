<?php

use App\Models\News;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\delete;
use function Pest\Laravel\get;
use function Pest\Laravel\patch;
use function Pest\Laravel\post;

it('opens the news list', function () {
    signIn();
    $response = get(route('news.index'));

    $response->assertSuccessful();
});

it('opens the create news page', function () {
    signIn();
    $response = get(route('news.create'));

    $response->assertSuccessful();
});

it('creates news with several photos', function () {
    Storage::fake('public');
    signIn();
    $files = [
        UploadedFile::fake()->image('test1.jpg', 1920, 1080),
        UploadedFile::fake()->image('test2.jpg', 1920, 1080),
    ];

    $uploadedFiles = [];
    foreach ($files as $file) {
        $uploadedFiles[] = uploadTemporarily($file, 'multiple-images');
    }

    $response = post(route('news.store'), [
        'news-title' => 'Test News',
        'description-textarea' => 'Description for test news',
        'multiple-images' => $uploadedFiles,
    ]);

    $response->assertSessionHas([
        'success' => 'Ziņa pievienota!',
    ]);

    foreach ($uploadedFiles as $uploadedFile) {
        Storage::disk('public')->assertExists('uploads/news/'.basename($uploadedFile));
    }

    assertDatabaseHas('news', [
        'title' => 'Test News',
        'description' => 'Description for test news',
    ]);

    foreach ($uploadedFiles as $uploadedFile) {
        assertDatabaseHas('news_images', [
            'news_id' => News::first()->id,
            'image_location' => basename($uploadedFile),
        ]);
    }
});

it('requires a title, text and photos for news', function () {
    signIn();
    $response = post(route('news.store'), [
        'news-title' => '',
        'description-textarea' => '',
        'multiple-images' => [],
    ]);

    $response->assertSessionHasErrors([
        'news-title' => 'Nav ievadīts virsraksts!',
        'description-textarea' => 'Nav ievadīts teksts!',
        'multiple-images' => 'Nav pievienotas bildes!',
    ]);
});

it('rejects a title longer than 100 characters', function () {
    signIn();
    $response = post(route('news.store'), [
        'news-title' => str_repeat('a', 101),
    ]);

    $response->assertSessionHasErrors([
        'news-title' => 'Virsrakts ir pārāk garš! Maksimālais simbolu skaits ir 100.',
    ]);
});

it('shows news on the public page', function () {
    Storage::fake('public');
    signIn();
    $news = News::factory()->create();
    $response = get('/news');

    $response->assertSuccessful();
    $response->assertSeeText($news->title);
    $response->assertSeeText($news->description);
});

it('opens the edit news page', function () {
    signIn();
    $news = News::factory()->create();
    $response = get(route('news.edit', $news));

    $response->assertSuccessful();
});

it('updates news and adds photos', function () {
    Storage::fake('public');
    signIn();
    $news = News::factory()->create();
    $files = [
        UploadedFile::fake()->image('test1.jpg', 1920, 1080),
        UploadedFile::fake()->image('test2.jpg', 1920, 1080),
    ];

    $uploadedFiles = [];
    foreach ($files as $file) {
        $uploadedFiles[] = uploadTemporarily($file, 'multiple-images');
    }

    $response = patch(route('news.update', $news), [
        'news-id' => $news->id,
        'news-title' => 'Updated News',
        'description-textarea' => 'Updated description for test news',
        'multiple-images' => $uploadedFiles,
    ]);

    $response->assertSessionHas([
        'success' => 'Ziņa atjaunota!',
    ]);

    foreach ($uploadedFiles as $uploadedFile) {
        Storage::disk('public')->assertExists('uploads/news/'.basename($uploadedFile));
    }

    assertDatabaseHas('news', [
        'id' => $news->id,
        'title' => 'Updated News',
        'description' => 'Updated description for test news',
    ]);

    foreach ($uploadedFiles as $uploadedFile) {
        assertDatabaseHas('news_images', [
            'news_id' => $news->id,
            'image_location' => basename($uploadedFile),
        ]);
    }
});

it('requires a title and text when updating news', function () {
    signIn();
    $news = News::factory()->create();

    $response = patch(route('news.update', $news), [
        'news-id' => $news->id,
        'news-title' => '',
        'description-textarea' => '',
    ]);

    $response->assertSessionHasErrors([
        'news-title' => 'Nav ievadīts virsraksts!',
        'description-textarea' => 'Nav ievadīts teksts!',
    ]);

});

it('deletes one photo from news', function () {
    Storage::fake('public');
    signIn();
    $news = News::factory()->create();
    $image = $news->images()->create([
        'image_location' => 'test.jpg',
    ]);
    Storage::disk('public')->put('uploads/news/test.jpg', 'photo');

    $response = delete(route('news.image.destroy', $image));

    $response->assertSessionHas([
        'success' => 'Bilde dzēsta',
    ]);

    Storage::disk('public')->assertMissing('uploads/news/test.jpg');

    assertDatabaseMissing('news_images', [
        'id' => $image->id,
        'image_location' => 'test.jpg',
    ]);
});

it('deletes news with its photos', function () {
    Storage::fake('public');
    signIn();
    $news = News::factory()->create();
    $image = $news->images()->create([
        'image_location' => 'test.jpg',
    ]);
    Storage::disk('public')->put('uploads/news/test.jpg', 'photo');

    $response = delete(route('news.destroy', $news));

    $response->assertSessionHas([
        'success' => 'Ziņa izdzēsta!',
    ]);

    Storage::disk('public')->assertMissing('uploads/news/test.jpg');

    assertDatabaseMissing('news', [
        'id' => $news->id,
        'title' => $news->title,
        'description' => $news->description,
    ]);

    assertDatabaseMissing('news_images', [
        'id' => $image->id,
        'image_location' => 'test.jpg',
    ]);
});

it('lists the newest news first', function () {
    News::factory()->count(2)->sequence(
        ['title' => 'Older news', 'created_at' => now()->subYear()],
        ['title' => 'Newer news', 'created_at' => now()->subDay()],
    )->create();

    get('/news')->assertSuccessful()->assertSeeTextInOrder(['Newer news', 'Older news']);
});
