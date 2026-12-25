<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\call;
use function Pest\Laravel\postJson;

it('stores an upload privately and hides its location', function (string $field) {
    fakePhotoDisks();
    signIn();

    $reference = uploadTemporarily(UploadedFile::fake()->image('photo.jpg'), $field);

    $stored = Storage::disk('local')->files('uploads');
    expect($stored)->toHaveCount(1);
    expect($reference)->not->toContain(basename($stored[0]));
})->with(['photo', 'photos']);

it('returns 422 for a file that is not an accepted photo', function (UploadedFile $file) {
    fakePhotoDisks();
    signIn();

    postJson(route('admin.uploads.store'), ['photo' => $file])->assertUnprocessable()->assertJsonValidationErrors('photo');

    Storage::disk('local')->assertDirectoryEmpty('uploads');
})->with([
    'a script' => fn () => new UploadedFile(__FILE__, 'photo.php', 'application/x-php', test: true),
    'a script named as a photo' => fn () => new UploadedFile(__FILE__, 'photo.jpg', 'image/jpeg', test: true),
    'a photo above 100 MB' => fn () => UploadedFile::fake()->image('photo.jpg')->size(100_001),
]);

it('removes a temporary upload again', function () {
    fakePhotoDisks();
    signIn();
    $reference = uploadTemporarily(UploadedFile::fake()->image('photo.jpg'));

    call('DELETE', route('admin.uploads.destroy'), content: $reference)->assertNoContent();

    Storage::disk('local')->assertDirectoryEmpty('uploads');
});

it('ignores a path that it did not hand out itself', function () {
    fakePhotoDisks();
    signIn();
    Storage::disk('local')->put('private.txt', 'keep');

    call('DELETE', route('admin.uploads.destroy'), content: 'private.txt')->assertNoContent();

    Storage::disk('local')->assertExists('private.txt');
});
