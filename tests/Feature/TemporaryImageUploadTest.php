<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\call;

it('stores an uploaded image temporarily', function (string $field) {
  Storage::fake('public');
  signIn();

  $path = uploadTemporarily(UploadedFile::fake()->image('photo.jpg'), $field);

  expect($path)->toStartWith('temp/');
  Storage::disk('public')->assertExists($path);
})->with(['single-image', 'multiple-images']);

it('removes a temporary upload again', function () {
  Storage::fake('local');
  signIn();
  Storage::disk('local')->put('public/temp/photo.jpg', 'photo');

  call('DELETE', route('image_temporary.destroy'), content: 'temp/photo.jpg')->assertSuccessful();

  Storage::disk('local')->assertMissing('public/temp/photo.jpg');
});
