<?php

use App\Models\User;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Vite;
use Tests\TestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\seed;

pest()->extend(TestCase::class)
    ->use(LazilyRefreshDatabase::class)
    ->beforeEach(function () {
        $this->withoutVite();
        Http::preventStrayRequests();
    })
    ->in('Feature');

pest()->extend(TestCase::class)
    ->use(LazilyRefreshDatabase::class)
    ->beforeEach(function () {
        Vite::useHotFile(storage_path('framework/testing/hot')); // Browser tests use the built files, also while npm run dev is running.
        fakePhotoDisks();
        seed(SiteContentSeeder::class);
    })
    ->in('Browser');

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
    return UploadedFile::fake()->createWithContent('camera.jpg', (string) file_get_contents(__DIR__.'/Fixtures/sideways-camera-photo.jpg'));
}

/**
 * The test camera photo as a file on this computer, ready for addPhoto().
 */
function cameraPhotoPath(): string
{
    return Storage::disk('local')->path((string) cameraPhoto()->store('uploads', 'local'));
}

/**
 * Checks for the short confirmation that the admin shows after saving.
 */
function toast(string $text): Closure
{
    return fn (string $event, array $toast): bool => $toast['slots']['text'] === $text;
}
