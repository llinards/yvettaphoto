<?php

use App\Livewire\Admin\PhotoGrid;
use App\Livewire\Admin\SinglePhoto;
use App\Models\Photo;
use App\Models\Series;
use Illuminate\Http\UploadedFile;
use Livewire\Livewire;

use function Pest\Laravel\assertModelExists;
use function Pest\Laravel\assertModelMissing;

it('shows the photos of a series', function () {
    signIn();
    $photo = Photo::factory()->create(['file_name' => 'birch.jpg']);

    Livewire::test(PhotoGrid::class, ['owner' => $photo->model])->assertSee('birch-1600.webp');
});

it('tells the admin that a photo is still being processed', function () {
    signIn();
    $photo = Photo::factory()->processing()->create();

    Livewire::test(PhotoGrid::class, ['owner' => $photo->model])->assertSee('Tiek apstrādāta');
});

it('adds several photos after the existing ones in the chosen order', function () {
    fakePhotoDisks();
    signIn();
    $series = Series::factory()->create();
    $existing = Photo::factory()->for($series, 'model')->create();

    Livewire::test(PhotoGrid::class, ['owner' => $series])
        ->set('uploads', [UploadedFile::fake()->image('one.jpg', 1200, 800), UploadedFile::fake()->image('two.jpg', 800, 1200)])
        ->assertHasNoErrors();

    expect($series->photos->pluck('width')->all())->toBe([$existing->width, 1200, 800]);
});

it('confirms an upload and marks only the new photos', function () {
    fakePhotoDisks();
    signIn();
    $series = Series::factory()->create();
    Photo::factory()->for($series, 'model')->create();

    $grid = Livewire::test(PhotoGrid::class, ['owner' => $series])
        ->assertDontSee('Jauna')
        ->call('startAdding')
        ->set('uploads', [UploadedFile::fake()->image('one.jpg', 1200, 800)])
        ->set('uploads', [UploadedFile::fake()->image('two.jpg', 800, 1200)])
        ->assertNotDispatched('toast-show')
        ->call('finishAdding')
        ->assertDispatched('toast-show', fn (string $event, array $toast): bool => $toast['slots']['heading'] === 'Pievienoto bilžu skaits: 2');

    expect(substr_count($grid->html(), 'Jauna'))->toBe(2);
});

it('does not confirm an upload when no photo was added', function () {
    fakePhotoDisks();
    signIn();

    Livewire::test(PhotoGrid::class, ['owner' => Series::factory()->create()])
        ->call('startAdding')
        ->set('uploads', [UploadedFile::fake()->create('notes.pdf', 10)])
        ->call('finishAdding')
        ->assertSee('notes.pdf')
        ->assertNotDispatched('toast-show');
});

it('reads the camera details and the upright size from a photo', function () {
    fakePhotoDisks();
    signIn();
    $series = Series::factory()->create();

    Livewire::test(PhotoGrid::class, ['owner' => $series])->set('uploads', [cameraPhoto()]);

    expect($series->photos()->sole())
        ->width->toBe(80)
        ->height->toBe(160)
        ->camera->toEqual(['make' => 'Canon', 'model' => 'Canon EOS R5', 'iso' => 400, 'aperture' => 2.8, 'exposure' => '1/250']);
});

it('moves a dragged photo to its new place', function () {
    signIn();
    $series = Series::factory()->create();
    [$first, $second, $third] = Photo::factory()->count(3)->for($series, 'model')->create();

    Livewire::test(PhotoGrid::class, ['owner' => $series])->call('sort', $third->id, 1)->assertDispatched('toast-show', toast('Secība saglabāta.'));

    expect($series->photos()->pluck('id')->all())->toBe([$first->id, $third->id, $second->id]);
});

it('updates the title and alt text of a photo', function () {
    signIn();
    $photo = Photo::factory()->create();

    Livewire::test(PhotoGrid::class, ['owner' => $photo->model])
        ->call('open', $photo->id)
        ->set('title', 'Thaw')
        ->set('alt', 'A birch at dawn')
        ->call('save')
        ->assertHasNoErrors();

    expect($photo->refresh())->title->toBe('Thaw')->alt->toBe('A birch at dawn');
});

it('copies a photo to the cover, so the cover stays when the photo is deleted', function () {
    fakePhotoDisks();
    signIn();
    $series = Series::factory()->create();
    $photo = $series->addPhoto(cameraPhotoPath(), attributes: ['alt' => 'A birch at dawn']);

    Livewire::test(PhotoGrid::class, ['owner' => $series])
        ->call('open', $photo->id)
        ->call('useAsCover')
        ->assertDispatched('photos-changed')
        ->call('open', $photo->id)
        ->call('delete');

    assertModelMissing($photo);
    expect($series->refresh()->cover)->alt->toBe('A birch at dawn')->height->toBe(160)->isReady()->toBeTrue();
    expect(imageOn('originals', $series->cover->getPathRelativeToRoot())->getImageWidth())->toBe(160);
});

it('gives a cover chosen from the photos the description of that photo, also after later changes', function () {
    fakePhotoDisks();
    signIn();
    $series = Series::factory()->create();
    $photo = $series->addPhoto(cameraPhotoPath(), attributes: ['alt' => 'A birch at dawn']);

    $grid = Livewire::test(PhotoGrid::class, ['owner' => $series])->call('open', $photo->id)->call('useAsCover');
    expect($series->refresh()->cover->alt)->toBe('A birch at dawn');

    $grid->call('open', $photo->id)->set('alt', 'A birch at dusk')->call('save')->assertDispatched('photos-changed');
    expect($series->refresh()->cover->alt)->toBe('A birch at dusk');
});

it('lets a chosen cover be described only through its photo', function () {
    signIn();
    $series = Series::factory()->create();
    $photo = Photo::factory()->for($series, 'model')->create(['alt' => 'A birch at dawn']);
    $cover = Photo::factory()->for($series, 'model')->cover()->create(['alt' => 'A birch at dawn', 'source_id' => $photo->id]);

    Livewire::test(SinglePhoto::class, ['owner' => $series])
        ->assertSee('Labot aprakstu')
        ->set('alt', 'Something else')
        ->assertForbidden();

    expect($cover->refresh()->alt)->toBe('A birch at dawn');
});

it('keeps the description of a cover that was uploaded separately', function () {
    signIn();
    $series = Series::factory()->create();
    $photo = Photo::factory()->for($series, 'model')->create();
    $cover = Photo::factory()->for($series, 'model')->cover()->create();

    Livewire::test(SinglePhoto::class, ['owner' => $series])->set('alt', 'Its own words')->assertOk();
    Livewire::test(PhotoGrid::class, ['owner' => $series])->call('open', $photo->id)->set('alt', 'A birch at dusk')->call('save');

    expect($cover->refresh()->alt)->toBe('Its own words');
});

it('gives a cover its own description again once its photo is deleted', function () {
    fakePhotoDisks();
    signIn();
    $series = Series::factory()->create();
    $photo = Photo::factory()->for($series, 'model')->create(['alt' => 'A birch at dawn']);
    $cover = Photo::factory()->for($series, 'model')->cover()->create(['alt' => 'A birch at dawn', 'source_id' => $photo->id]);

    Livewire::test(PhotoGrid::class, ['owner' => $series])->call('open', $photo->id)->call('delete')->assertDispatched('photos-changed');
    expect($cover->refresh()->alt)->toBe('A birch at dawn');

    Livewire::test(SinglePhoto::class, ['owner' => $series])->set('alt', 'New words')->assertOk();
    expect($cover->refresh()->alt)->toBe('New words');
});

it('downloads the untouched original', function () {
    fakePhotoDisks();
    signIn();
    $series = Series::factory()->create(['title' => 'Spring']);
    $photo = $series->addPhoto(cameraPhotoPath());

    Livewire::test(PhotoGrid::class, ['owner' => $series])
        ->call('open', $photo->id)
        ->call('download')
        ->assertFileDownloaded('spring.jpg', cameraPhoto()->getContent());
});

it('deletes one photo and keeps the others', function () {
    fakePhotoDisks();
    signIn();
    [$removed, $kept] = Photo::factory()->count(2)->for(Series::factory(), 'model')->create();

    Livewire::test(PhotoGrid::class, ['owner' => $removed->model])
        ->call('open', $removed->id)
        ->call('delete');

    assertModelMissing($removed);
    assertModelExists($kept);
});

it('does not open a photo of another series', function () {
    signIn();
    $photo = Photo::factory()->create();

    Livewire::test(PhotoGrid::class, ['owner' => Series::factory()->create()])->call('open', $photo->id)->assertNotFound();
});
