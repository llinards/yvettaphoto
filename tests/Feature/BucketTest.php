<?php

use App\Livewire\Admin\PhotoGrid;
use App\Models\Photo;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\FileUploadConfiguration;
use Livewire\Livewire;

use function Pest\Laravel\artisan;
use function Pest\Laravel\travel;

/**
 * The buckets as Laravel Cloud describes them to the application.
 */
function cloudBuckets(): string
{
    $bucket = fn (string $name): array => [
        'disk' => $name,
        'bucket' => $name,
        'access_key_id' => 'key',
        'access_key_secret' => 'secret',
        'url' => "https://{$name}.example.com",
        'endpoint' => 'https://buckets.example.com',
    ];

    return json_encode([$bucket('originals'), $bucket('photos')], JSON_THROW_ON_ERROR);
}

it('reports a photo that a bucket did not store', function (string $disk) {
    $_SERVER['LARAVEL_CLOUD'] = '1';
    $_SERVER['LARAVEL_CLOUD_DISK_CONFIG'] = cloudBuckets();

    try {
        $this->refreshApplication();
    } finally {
        unset($_SERVER['LARAVEL_CLOUD'], $_SERVER['LARAVEL_CLOUD_DISK_CONFIG']);
    }

    expect(config("filesystems.disks.{$disk}"))->driver->toBe('s3')->throw->toBeTrue();
})->with(['originals', 'photos']);

it('downloads an original straight from its private bucket for a few minutes', function () {
    signIn();
    $photo = Photo::factory()->create(['file_name' => 'pavasaris-ā.jpg']);
    config(['filesystems.disks.originals' => [
        'driver' => 's3', 'key' => 'key', 'secret' => 'secret', 'region' => 'auto', 'bucket' => 'originals', 'endpoint' => 'https://buckets.example.com', 'throw' => true,
    ]]);
    Storage::forgetDisk('originals');

    $download = Livewire::test(PhotoGrid::class, ['owner' => $photo->model])->call('open', $photo->id)->call('download');

    parse_str((string) parse_url($download->effects['redirect'], PHP_URL_QUERY), $query);
    expect(urldecode($download->effects['redirect']))->toStartWith('https://originals.buckets.example.com/'.$photo->getPathRelativeToRoot().'?')
        ->and((int) $query['X-Amz-Expires'])->toBeBetween(290, 300)
        ->and($query['response-content-disposition'])->toBe("attachment; filename=pavasaris-a.jpg; filename*=utf-8''pavasaris-%C4%81.jpg");
});

it('deletes uploads that never became a photo after a day', function () {
    $uploads = FileUploadConfiguration::storage();
    $uploads->put(FileUploadConfiguration::path('abandoned.jpg'), 'photo');
    travel(25)->hours();
    $uploads->put(FileUploadConfiguration::path('just-sent.jpg'), 'photo');
    touch($uploads->path(FileUploadConfiguration::path('just-sent.jpg')), now()->timestamp);

    artisan('photos:delete-old-uploads')->assertSuccessful();

    expect($uploads->allFiles(FileUploadConfiguration::path()))->toBe([FileUploadConfiguration::path('just-sent.jpg')]);
});

it('looks for old uploads every day', function () {
    artisan('schedule:list')->expectsOutputToContain('photos:delete-old-uploads')->assertSuccessful();
});
