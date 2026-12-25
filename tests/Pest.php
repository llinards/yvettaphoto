<?php

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\post;

pest()->extend(TestCase::class)
    ->use(LazilyRefreshDatabase::class)
    ->beforeEach(function () {
        $this->withoutVite();
        Http::preventStrayRequests();
    })
    ->in('Feature');

function signIn(): User
{
    $user = User::factory()->create();
    actingAs($user);

    return $user;
}

/**
 * Uploads a file the way the admin's upload field does and returns its temporary path.
 */
function uploadTemporarily(UploadedFile $file, string $field = 'single-image'): string
{
    $payload = $field === 'multiple-images' ? [$file] : $file;

    return post(route('image_temporary.store'), [$field => $payload])->assertSuccessful()->content();
}

/**
 * A photo taken with the camera held upright: stored sideways, red at the top and blue at the bottom.
 */
function cameraPhoto(): UploadedFile
{
    return new UploadedFile(__DIR__.'/Fixtures/sideways-camera-photo.jpg', 'camera.jpg', 'image/jpeg', test: true);
}
