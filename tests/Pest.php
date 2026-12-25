<?php

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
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

function fakePhotoDisks(): void
{
    Storage::fake('local');
    Storage::fake('originals');
    Storage::fake('photos');
}

/**
 * Uploads a file the way the admin's upload field does and returns the reference its form sends back.
 */
function uploadTemporarily(UploadedFile $file, string $field = 'photo'): string
{
    $payload = $field === 'photos' ? [$file] : $file;

    return post(route('admin.uploads.store'), [$field => $payload])->assertSuccessful()->content();
}

/**
 * Reads an image from a disk with Imagick, which also sees its embedded details.
 */
function imageOn(string $disk, string $path): Imagick
{
    return new Imagick(Storage::disk($disk)->path($path));
}

/**
 * A photo taken with the camera held upright: stored sideways, red at the top and blue at the bottom.
 */
function cameraPhoto(): UploadedFile
{
    return new UploadedFile(__DIR__.'/Fixtures/sideways-camera-photo.jpg', 'camera.jpg', 'image/jpeg', test: true);
}
