<?php

use App\Models\Photo;
use App\Models\Series;
use Illuminate\Http\UploadedFile;

use function Pest\Laravel\assertDatabaseEmpty;
use function Pest\Laravel\assertModelExists;
use function Pest\Laravel\assertModelMissing;
use function Pest\Laravel\delete;
use function Pest\Laravel\get;
use function Pest\Laravel\patch;
use function Pest\Laravel\post;

it('opens the photos of a series', function () {
    signIn();
    $photo = Photo::factory()->create(['file_name' => 'birch.jpg']);

    get(route('admin.series.photos.index', $photo->model))->assertSuccessful()->assertSee('birch-1600.webp');
});

it('tells the admin that a photo is still being processed', function () {
    signIn();
    $photo = Photo::factory()->processing()->create();

    get(route('admin.series.photos.index', $photo->model))->assertSuccessful()->assertSee('Bilde tiek apstrādāta');
});

it('adds several photos to a series in the chosen order', function () {
    fakePhotoDisks();
    signIn();
    $series = Series::factory()->create();
    $photos = [
        uploadTemporarily(UploadedFile::fake()->image('one.jpg', 1200, 800), 'photos'),
        uploadTemporarily(UploadedFile::fake()->image('two.jpg', 800, 1200), 'photos'),
    ];

    $response = post(route('admin.series.photos.store', $series), ['photos' => $photos]);

    $response->assertSessionHas('success', 'Pievienots!');
    expect($series->photos->map->only('width', 'height', 'camera')->all())->toBe([
        ['width' => 1200, 'height' => 800, 'camera' => null],
        ['width' => 800, 'height' => 1200, 'camera' => null],
    ]);
});

it('reads the camera details and the upright size from a photo', function () {
    fakePhotoDisks();
    signIn();
    $series = Series::factory()->create();

    post(route('admin.series.photos.store', $series), ['photos' => [uploadTemporarily(cameraPhoto(), 'photos')]]);

    expect($series->photos()->sole())
        ->width->toBe(80)
        ->height->toBe(160)
        ->camera->toEqual(['make' => 'Canon', 'model' => 'Canon EOS R5', 'iso' => 400, 'aperture' => 2.8, 'exposure' => '1/250']);
});

it('requires photos', function () {
    signIn();
    $series = Series::factory()->create();

    post(route('admin.series.photos.store', $series))->assertSessionHasErrors(['photos' => 'Nav izvēlētas bildes!']);

    assertDatabaseEmpty('media');
});

it('updates the title and alt text of a photo', function () {
    signIn();
    $photo = Photo::factory()->create();

    $response = patch(route('admin.photos.update', $photo), ['title' => 'Thaw', 'alt' => 'A birch at dawn']);

    $response->assertSessionHas('success', 'Atjaunots!');
    expect($photo->refresh())->title->toBe('Thaw')->alt->toBe('A birch at dawn');
});

it('deletes one photo and keeps the others', function () {
    fakePhotoDisks();
    signIn();
    [$removed, $kept] = Photo::factory()->count(2)->for(Series::factory(), 'model')->create();

    $response = delete(route('admin.photos.destroy', $removed));

    $response->assertSessionHas('success', 'Bilde izdzēsta!');
    assertModelMissing($removed);
    assertModelExists($kept);
});
