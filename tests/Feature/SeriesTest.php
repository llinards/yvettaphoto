<?php

use App\Livewire\Admin\SeriesEditor;
use App\Livewire\Admin\SeriesList;
use App\Livewire\Admin\SinglePhoto;
use App\Models\Photo;
use App\Models\Series;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

use function Pest\Laravel\assertDatabaseEmpty;
use function Pest\Laravel\assertModelMissing;
use function Pest\Laravel\get;

it('opens the series list and the editor', function () {
    signIn();
    $series = Series::factory()->create();

    get(route('admin.series.index'))->assertSuccessful()->assertSee($series->title);
    get(route('admin.series.edit', $series))->assertSuccessful()->assertSee($series->title);
});

it('creates a series that visitors do not see yet', function () {
    signIn();

    Livewire::test(SeriesList::class)
        ->set('title', 'Test Series')
        ->call('create')
        ->assertRedirect(route('admin.series.edit', 'test-series'));

    expect(Series::sole())->title->toBe('Test Series')->slug->toBe('test-series')->is_visible->toBeFalse();
});

it('requires a title for a new series', function () {
    signIn();

    Livewire::test(SeriesList::class)
        ->call('create')
        ->assertHasErrors(['title' => 'required']);

    assertDatabaseEmpty('series');
});

it('gives a second series with the same title its own address', function () {
    Series::factory()->count(2)->create(['title' => 'Spring']);

    expect(Series::pluck('slug')->all())->toBe(['spring', 'spring-2']);
});

it('saves the texts of a series in both languages', function () {
    signIn();
    $series = Series::factory()->create()->refresh();

    Livewire::test(SeriesEditor::class, ['series' => $series])
        ->set('title', 'The Familiar Obscured')
        ->set('title_lv', 'Pazīstamais. Nezināms.')
        ->set('description', '<p>English text</p>')
        ->set('description_lv', '<p>Teksts latviski</p>')
        ->set('search_description', 'Photographs of fog')
        ->call('save')
        ->assertHasNoErrors();

    expect($series->refresh())
        ->title->toBe('The Familiar Obscured')
        ->title_lv->toBe('Pazīstamais. Nezināms.')
        ->description->toBe('<p>English text</p>')
        ->description_lv->toBe('<p>Teksts latviski</p>')
        ->search_description->toBe('Photographs of fog');
});

it('stores an emptied text as no text', function () {
    signIn();
    $series = Series::factory()->create(['description_lv' => '<p>Teksts</p>'])->refresh();

    Livewire::test(SeriesEditor::class, ['series' => $series])
        ->set('description_lv', '<p></p>')
        ->call('save');

    expect($series->refresh()->description_lv)->toBeNull();
});

it('keeps the address and the photo files when a series is renamed', function () {
    fakePhotoDisks();
    signIn();
    $series = Series::factory()->create(['title' => 'Old Name'])->refresh();
    $photo = $series->addPhoto(cameraPhotoPath());
    $address = $photo->refresh()->webUrl();

    Livewire::test(SeriesEditor::class, ['series' => $series])
        ->set('title', 'New Name')
        ->call('save');

    expect($series->refresh())->title->toBe('New Name')->slug->toBe('old-name');
    expect($photo->refresh()->webUrl())->toBe($address);
    Storage::disk('photos')->assertExists($photo->webPath(80));
});

it('shows visitors the series in the order they were dragged to', function () {
    signIn();
    [$first, $second, $third] = Series::factory()->count(3)->sequence(
        ['title' => 'First made'],
        ['title' => 'Second made'],
        ['title' => 'Third made'],
    )->create();

    Livewire::test(SeriesList::class)->call('sort', $first->id, 0)->assertDispatched('toast-show', toast('Secība saglabāta.'));

    get('/portfolio')->assertSeeTextInOrder(['First made', 'Third made', 'Second made']);
});

it('replaces the cover of a series and deletes the old files', function () {
    fakePhotoDisks();
    signIn();
    $series = Series::factory()->create(['title' => 'Spring']);
    $oldCover = $series->addPhoto(cameraPhotoPath(), 'cover');

    Livewire::test(SinglePhoto::class, ['owner' => $series])
        ->set('upload', UploadedFile::fake()->image('new.jpg', 1920, 1080))
        ->assertHasNoErrors();

    assertModelMissing($oldCover);
    expect($series->refresh()->cover)->file_name->toBe('spring.jpg')->width->toBe(1920)->height->toBe(1080)->isReady()->toBeTrue();
    Storage::disk('originals')->assertExists("{$series->cover->uuid}/spring.jpg")->assertMissing($oldCover->uuid);
    Storage::disk('photos')->assertExists($series->cover->webPath(1920))->assertMissing($oldCover->uuid);
});

it('does not remove a cover that a series needs', function () {
    signIn();
    $cover = Photo::factory()->cover()->create();

    Livewire::test(SinglePhoto::class, ['owner' => $cover->model])
        ->call('remove')
        ->assertForbidden();

    expect($cover->refresh()->exists)->toBeTrue();
});

it('shows visitors the old cover until the new one is ready', function () {
    $series = Series::factory()->create();
    Photo::factory()->for($series, 'model')->cover()->create(['file_name' => 'old-cover.jpg']);
    Photo::factory()->for($series, 'model')->cover()->processing()->create(['file_name' => 'new-cover.jpg']);

    get('/portfolio')->assertSuccessful()->assertSee('old-cover-1600.webp')->assertDontSee('new-cover');
});

it('keeps a hidden series from visitors but lets the admin look at it', function () {
    $series = Series::factory()->create(['title' => 'Not ready', 'is_visible' => false]);

    get('/portfolio')->assertSuccessful()->assertDontSee('Not ready');
    get(route('portfolio.show', $series))->assertNotFound();

    signIn();
    get(route('portfolio.show', $series))->assertSuccessful()->assertSee('Not ready');
});

it('deletes a series together with its photos and files', function () {
    fakePhotoDisks();
    signIn();
    $series = Series::factory()->create()->refresh();
    $photo = $series->addPhoto(cameraPhotoPath());

    Livewire::test(SeriesEditor::class, ['series' => $series])
        ->call('delete')
        ->assertRedirect(route('admin.series.index'));

    assertModelMissing($series);
    assertModelMissing($photo);
    Storage::disk('originals')->assertMissing($photo->uuid);
    Storage::disk('photos')->assertMissing($photo->uuid);
});
