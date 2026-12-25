<?php

use App\Models\Photo;
use App\Models\Series;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function addToSeries(UploadedFile $file): Photo
{
    fakePhotoDisks();
    $path = Storage::disk('local')->path((string) $file->store('uploads', 'local'));

    return Series::factory()->create(['title' => 'Spring'])->addPhoto($path)->refresh();
}

it('makes several web sizes, none larger than 2560 pixels', function () {
    $photo = addToSeries(UploadedFile::fake()->image('large.jpg', 3000, 2000));

    $web = imageOn('photos', $photo->webPath(max($photo->web_widths)));
    expect([$web->getImageFormat(), $web->getImageWidth(), $web->getImageHeight()])->toBe(['WEBP', 2560, 1707]);
    expect($photo->web_widths)->toBe([480, 800, 1200, 1600, 2048, 2560]);
});

it('does not enlarge a small photo', function () {
    $photo = addToSeries(UploadedFile::fake()->image('small.jpg', 600, 600));

    expect($photo->web_widths)->toBe([480, 600]);
    expect(imageOn('photos', $photo->webPath(600))->getImageWidth())->toBe(600);
});

it('turns a sideways photo upright', function () {
    $photo = addToSeries(cameraPhoto());

    $web = imageOn('photos', $photo->webPath(max($photo->web_widths)));

    expect([$web->getImageWidth(), $web->getImageHeight()])->toBe([80, 160]);
    expect($web->getImagePixelColor(40, 10)->getColor())->r->toBeGreaterThan(150)->b->toBeLessThan(100);
    expect($web->getImagePixelColor(40, 150)->getColor())->b->toBeGreaterThan(150)->r->toBeLessThan(100);
});

it('keeps the colour profile and removes location and camera details from the web sizes', function () {
    $source = new Imagick;
    $source->newImage(900, 600, 'orange', 'jpeg');
    $source->setImageProfile('icc', file_get_contents(__DIR__.'/../Fixtures/colour-profile.icc'));
    $source->setImageProfile('exif', (new Imagick(__DIR__.'/../Fixtures/sideways-camera-photo.jpg'))->getImageProfile('exif'));

    $photo = addToSeries(UploadedFile::fake()->createWithContent('photo.jpg', $source->getImageBlob()));

    $files = Storage::disk('photos')->allFiles();
    expect($files)->toHaveCount(3);
    foreach ($files as $file) {
        expect(array_keys(imageOn('photos', $file)->getImageProfiles()))->toBe(['icc']);
    }
    expect(imageOn('originals', $photo->getPathRelativeToRoot())->getImageProfiles())->toHaveKeys(['exif', 'icc']);
});

it('never changes the original', function () {
    $original = file_get_contents(cameraPhoto()->getPathname());

    $photo = addToSeries(cameraPhoto());

    expect(Storage::disk('originals')->get($photo->getPathRelativeToRoot()))->toBe($original);
});
