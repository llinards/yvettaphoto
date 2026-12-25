<?php

use App\Models\Photo;
use App\Models\Series;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\assertDatabaseEmpty;
use function Pest\Laravel\assertModelMissing;
use function Pest\Laravel\delete;
use function Pest\Laravel\get;
use function Pest\Laravel\patch;
use function Pest\Laravel\post;

it('opens the series list, create and edit pages', function () {
    signIn();
    $series = Series::factory()->create();

    get(route('admin.series.index'))->assertSuccessful()->assertSee($series->title);
    get(route('admin.series.create'))->assertSuccessful();
    get(route('admin.series.edit', $series))->assertSuccessful()->assertSee($series->title);
});

it('creates a series with a cover', function () {
    fakePhotoDisks();
    signIn();
    $cover = uploadTemporarily(UploadedFile::fake()->image('cover.jpg', 1920, 1080));

    $response = post(route('admin.series.store'), [
        'title' => 'Test Series',
        'description' => '<p>About this series</p>',
        'photo' => $cover,
    ]);

    $series = Series::sole();
    $response->assertRedirect(route('admin.series.photos.index', $series))->assertSessionHas('success', 'Kategorija pievienota!');
    expect($series)->title->toBe('Test Series')->slug->toBe('test-series')->description->toBe('<p>About this series</p>');
    expect($series->cover)->file_name->toBe('test-series.jpg')->width->toBe(1920)->height->toBe(1080)->isReady()->toBeTrue();
    Storage::disk('originals')->assertExists("{$series->cover->uuid}/test-series.jpg");
    Storage::disk('photos')->assertExists($series->cover->webPath(1920));
    Storage::disk('local')->assertDirectoryEmpty('uploads');
});

it('requires a title and a cover for a new series', function () {
    signIn();

    $response = post(route('admin.series.store'), ['title' => '', 'photo' => '']);

    $response->assertSessionHasErrors([
        'title' => 'Nav norādīts kategorijas nosaukums.',
        'photo' => 'Nav pievienota kategorijas titulbilde.',
    ]);
    assertDatabaseEmpty('series');
});

it('creates nothing when the uploaded cover is no longer available', function () {
    fakePhotoDisks();
    signIn();

    $response = post(route('admin.series.store'), ['title' => 'Test Series', 'photo' => 'not-an-upload']);

    $response->assertSessionHasErrors(['photo' => 'Bilde vairs nav pieejama. Pievieno to vēlreiz.']);
    assertDatabaseEmpty('series');
});

it('gives a second series with the same title its own address', function () {
    Series::factory()->count(2)->create(['title' => 'Spring']);

    expect(Series::pluck('slug')->all())->toBe(['spring', 'spring-2']);
});

it('keeps the address and the photo files when a series is renamed', function () {
    fakePhotoDisks();
    signIn();
    $series = Series::factory()->create(['title' => 'Old Name']);
    $photo = $series->addPhoto(cameraPhoto()->store('uploads', 'local') |> Storage::disk('local')->path(...));
    $address = $photo->refresh()->webUrl();

    $response = patch(route('admin.series.update', $series), ['title' => 'New Name', 'description' => 'New text']);

    $response->assertRedirect(route('admin.series.index'))->assertSessionHas('success', 'Kategorija atjaunota!');
    expect($series->refresh())->title->toBe('New Name')->slug->toBe('old-name')->description->toBe('New text');
    expect($photo->refresh()->webUrl())->toBe($address);
    Storage::disk('photos')->assertExists($photo->webPath(80));
});

it('replaces the cover of a series and deletes the old files', function () {
    fakePhotoDisks();
    signIn();
    $series = Series::factory()->create(['title' => 'Spring']);
    $oldCover = $series->addPhoto(cameraPhoto()->store('uploads', 'local') |> Storage::disk('local')->path(...), 'cover');
    $cover = uploadTemporarily(UploadedFile::fake()->image('new.jpg', 800, 800));

    patch(route('admin.series.update', $series), ['title' => 'Spring', 'photo' => $cover])
        ->assertSessionHas('success', 'Kategorija atjaunota!');

    assertModelMissing($oldCover);
    expect($series->cover)->width->toBe(800);
    Storage::disk('originals')->assertMissing($oldCover->uuid);
    Storage::disk('photos')->assertMissing($oldCover->uuid);
});

it('shows visitors the old cover until the new one is ready', function () {
    $series = Series::factory()->create();
    Photo::factory()->for($series, 'model')->cover()->create(['file_name' => 'old-cover.jpg']);
    Photo::factory()->for($series, 'model')->cover()->processing()->create(['file_name' => 'new-cover.jpg']);

    get('/portfolio')->assertSuccessful()->assertSee('old-cover-1600.webp')->assertDontSee('new-cover');
});

it('deletes a series together with its photos and files', function () {
    fakePhotoDisks();
    signIn();
    $series = Series::factory()->create();
    $photo = $series->addPhoto(cameraPhoto()->store('uploads', 'local') |> Storage::disk('local')->path(...));

    $response = delete(route('admin.series.destroy', $series));

    $response->assertRedirect(route('admin.series.index'))->assertSessionHas('success', 'Kategorija un tās bildes izdzēstas!');
    assertModelMissing($series);
    assertModelMissing($photo);
    Storage::disk('originals')->assertMissing($photo->uuid);
    Storage::disk('photos')->assertMissing($photo->uuid);
});
