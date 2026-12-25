<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\get;
use function Pest\Laravel\post;

it('opens the change cover photo page', function () {
    signIn();

    get(route('admin.cover_photo.create'))->assertSuccessful();
});

it('replaces the home cover photo', function () {
    Storage::fake('public');
    signIn();
    Storage::disk('public')->put('uploads/cover_photos/home-bg.jpg', 'old cover');
    $cover = uploadTemporarily(UploadedFile::fake()->image('test.jpg'));

    $response = post(route('admin.cover_photo.store'), ['single-image' => $cover]);

    $response->assertRedirect('/admin')->assertSessionHas('success', 'Titulbilde nomainīta!');
    expect(Storage::disk('public')->get('uploads/cover_photos/home-bg.jpg'))->not->toBe('old cover');
});

it('requires a cover photo', function () {
    signIn();

    post(route('admin.cover_photo.store'))->assertSessionHasErrors(['single-image' => 'Nav izvēlēta bilde!']);
});
