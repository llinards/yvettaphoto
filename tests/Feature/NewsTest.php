<?php

use App\Livewire\Admin\PhotoGrid;
use App\Livewire\Admin\PostEditor;
use App\Livewire\Admin\PostList;
use App\Models\Photo;
use App\Models\Post;
use Illuminate\Http\UploadedFile;
use Livewire\Livewire;

use function Pest\Laravel\assertDatabaseEmpty;
use function Pest\Laravel\assertModelExists;
use function Pest\Laravel\assertModelMissing;
use function Pest\Laravel\freezeSecond;
use function Pest\Laravel\get;

it('opens the news list and the editor', function () {
    signIn();
    $post = Post::factory()->create();

    get(route('admin.posts.index'))->assertSuccessful()->assertSee($post->title);
    get(route('admin.posts.edit', $post))->assertSuccessful()->assertSee($post->title);
});

it('creates news that visitors do not see yet', function () {
    freezeSecond();
    signIn();

    Livewire::test(PostList::class)
        ->set('title', 'Test News')
        ->call('create')
        ->assertRedirect(route('admin.posts.edit', Post::sole()));

    expect(Post::sole())->title->toBe('Test News')->published_at->toEqual(now())->is_visible->toBeFalse();
    get('/news')->assertSuccessful()->assertDontSee('Test News');
});

it('requires a title for news', function () {
    signIn();

    Livewire::test(PostList::class)
        ->call('create')
        ->assertHasErrors(['title' => 'required']);

    assertDatabaseEmpty('posts');
});

it('saves changed news', function () {
    signIn();
    $post = Post::factory()->create(['published_at' => '2026-03-05 14:30:00', 'is_visible' => false]);

    Livewire::test(PostEditor::class, ['post' => $post])
        ->assertSet('date', '2026-03-05')
        ->set('title', 'Updated News')
        ->set('body', '<p>Updated text</p>')
        ->set('date', '2026-04-01')
        ->set('is_visible', true)
        ->call('save')
        ->assertHasNoErrors();

    expect($post->refresh())
        ->title->toBe('Updated News')
        ->body->toBe('<p>Updated text</p>')
        ->published_at->toDateTimeString()->toBe('2026-04-01 14:30:00')
        ->is_visible->toBeTrue();
});

it('keeps the old news when the new details are not valid', function (array $changes, string $field) {
    signIn();
    $post = Post::factory()->create(['title' => 'Unchanged'])->refresh();

    Livewire::test(PostEditor::class, ['post' => $post])
        ->set($changes)
        ->call('save')
        ->assertHasErrors($field);

    expect($post->refresh()->title)->toBe('Unchanged');
})->with([
    'no title' => [['title' => ''], 'title'],
    'title too long' => [['title' => str_repeat('a', 256)], 'title'],
    'no date' => [['title' => 'Changed', 'date' => null], 'date'],
]);

it('adds photos to the existing ones of news', function () {
    fakePhotoDisks();
    signIn();
    $post = Post::factory()->create();
    $existing = Photo::factory()->for($post, 'model')->create();

    Livewire::test(PhotoGrid::class, ['owner' => $post])->set('uploads', [UploadedFile::fake()->image('one.jpg', 1920, 1080)]);

    expect($post->photos)->toHaveCount(2)->first()->id->toBe($existing->id);
});

it('deletes one photo from news', function () {
    fakePhotoDisks();
    signIn();
    $photo = Photo::factory()->for(Post::factory(), 'model')->create();

    Livewire::test(PhotoGrid::class, ['owner' => $photo->model])->call('open', $photo->id)->call('delete');

    assertModelMissing($photo);
    assertModelExists($photo->model);
});

it('deletes news with its photos', function () {
    fakePhotoDisks();
    signIn();
    $photo = Photo::factory()->for(Post::factory(), 'model')->create();

    Livewire::test(PostEditor::class, ['post' => $photo->model->refresh()])
        ->call('delete')
        ->assertRedirect(route('admin.posts.index'));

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
