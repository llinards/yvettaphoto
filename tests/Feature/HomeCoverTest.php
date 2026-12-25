<?php

use App\Models\Site;
use Illuminate\Http\UploadedFile;

use function Pest\Laravel\get;
use function Pest\Laravel\put;

it('opens the change cover photo page', function () {
    signIn();

    get(route('admin.cover.edit'))->assertSuccessful();
});

it('shows a new home cover to visitors right away', function () {
    fakePhotoDisks();
    signIn();
    $cover = uploadTemporarily(UploadedFile::fake()->image('test.jpg', 2000, 1000));

    $response = put(route('admin.cover.update'), ['photo' => $cover]);

    $response->assertRedirect(route('admin.index'))->assertSessionHas('success', 'Titulbilde nomainīta!');
    get('/')->assertSuccessful()->assertSee(Site::current()->cover->webUrl(), false);
});

it('requires a cover photo', function () {
    signIn();

    put(route('admin.cover.update'))->assertSessionHasErrors(['photo' => 'Nav izvēlēta bilde!']);
});
