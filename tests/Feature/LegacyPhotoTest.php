<?php

use App\Models\Photo;

use function Pest\Laravel\get;

it('redirects an old photo address permanently to the new one', function () {
    $photo = Photo::factory()->create(['legacy_path' => 'uploads/spring/old-name.jpg']);

    get('/storage/uploads/spring/old-name.jpg')->assertMovedPermanently()->assertRedirect($photo->webUrl());
});

it('returns 404 for an old address without a photo', function () {
    get('/storage/uploads/spring/unknown.jpg')->assertNotFound();
});
