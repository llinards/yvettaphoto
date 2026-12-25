<?php

use App\Models\Photo;
use App\Models\Post;
use Illuminate\Http\UploadedFile;

use function Pest\Laravel\assertDatabaseEmpty;
use function Pest\Laravel\assertModelExists;
use function Pest\Laravel\assertModelMissing;
use function Pest\Laravel\delete;
use function Pest\Laravel\freezeSecond;
use function Pest\Laravel\get;
use function Pest\Laravel\patch;
use function Pest\Laravel\post;

it('opens the news list, create and edit pages', function () {
    signIn();
    $post = Post::factory()->create();

    get(route('admin.posts.index'))->assertSuccessful()->assertSee($post->title);
    get(route('admin.posts.create'))->assertSuccessful();
    get(route('admin.posts.edit', $post))->assertSuccessful()->assertSee($post->title);
});

it('publishes news with several photos', function () {
    freezeSecond();
    fakePhotoDisks();
    signIn();
    $photos = [
        uploadTemporarily(UploadedFile::fake()->image('one.jpg', 1920, 1080), 'photos'),
        uploadTemporarily(UploadedFile::fake()->image('two.jpg', 1920, 1080), 'photos'),
    ];

    $response = post(route('admin.posts.store'), ['title' => 'Test News', 'body' => 'Text of the news', 'photos' => $photos]);

    $response->assertRedirect(route('admin.posts.index'))->assertSessionHas('success', 'Ziņa pievienota!');
    $post = Post::sole();
    expect($post)->title->toBe('Test News')->body->toBe('Text of the news')->published_at->toEqual(now());
    expect($post->photos)->toHaveCount(2);
});

it('requires a title, text and photos for news', function () {
    signIn();

    $response = post(route('admin.posts.store'), ['title' => '', 'body' => '', 'photos' => []]);

    $response->assertSessionHasErrors([
        'title' => 'Nav ievadīts virsraksts!',
        'body' => 'Nav ievadīts teksts!',
        'photos' => 'Nav pievienotas bildes!',
    ]);
    assertDatabaseEmpty('posts');
});

it('rejects a title longer than 100 characters', function () {
    signIn();

    $response = post(route('admin.posts.store'), ['title' => str_repeat('a', 101)]);

    $response->assertSessionHasErrors(['title' => 'Virsrakts ir pārāk garš! Maksimālais simbolu skaits ir 100.']);
});

it('updates news and adds photos to the existing ones', function () {
    fakePhotoDisks();
    signIn();
    $post = Post::factory()->create();
    $existing = Photo::factory()->for($post, 'model')->create();
    $photo = uploadTemporarily(UploadedFile::fake()->image('one.jpg', 1920, 1080), 'photos');

    $response = patch(route('admin.posts.update', $post), ['title' => 'Updated News', 'body' => 'Updated text', 'photos' => [$photo]]);

    $response->assertSessionHas('success', 'Ziņa atjaunota!');
    expect($post->refresh())->title->toBe('Updated News')->body->toBe('Updated text');
    expect($post->photos)->toHaveCount(2)->first()->id->toBe($existing->id);
});

it('requires a title and text when updating news', function () {
    signIn();
    $post = Post::factory()->create(['title' => 'Unchanged']);

    $response = patch(route('admin.posts.update', $post), ['title' => '', 'body' => '']);

    $response->assertSessionHasErrors(['title' => 'Nav ievadīts virsraksts!', 'body' => 'Nav ievadīts teksts!']);
    expect($post->refresh()->title)->toBe('Unchanged');
});

it('deletes one photo from news', function () {
    fakePhotoDisks();
    signIn();
    $photo = Photo::factory()->for(Post::factory(), 'model')->create();

    delete(route('admin.photos.destroy', $photo))->assertSessionHas('success', 'Bilde izdzēsta!');

    assertModelMissing($photo);
    assertModelExists($photo->model);
});

it('deletes news with its photos', function () {
    fakePhotoDisks();
    signIn();
    $photo = Photo::factory()->for(Post::factory(), 'model')->create();

    delete(route('admin.posts.destroy', $photo->model))->assertSessionHas('success', 'Ziņa izdzēsta!');

    assertModelMissing($photo->model);
    assertModelMissing($photo);
});

it('shows visitors the newest news first, with text and photos', function () {
    Post::factory()->create(['title' => 'Older news', 'published_at' => now()->subYear()]);
    $post = Post::factory()->create(['title' => 'Newer news', 'body' => '<p>In the <em>gallery</em></p>', 'published_at' => '2026-03-05 12:00:00']);
    Photo::factory()->for($post, 'model')->create(['file_name' => 'gallery.jpg']);

    get('/news')
        ->assertSuccessful()
        ->assertSeeInOrder(['Newer news', '<p>In the <em>gallery</em></p>', '05/03/2026', 'gallery-1600.webp', 'Older news'], false);
});
