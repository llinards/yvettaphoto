<?php

namespace App\Support\Photos;

use App\Models\Photo;
use App\Models\Post;
use App\Models\Section;
use App\Models\Series;
use App\Models\Site;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\ValidationException;
use ImagickException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

/**
 * Turns an upload from the admin into a photo.
 */
final class PhotoUpload
{
    private const array TYPES = ['jpg', 'jpeg', 'png', 'webp', 'avif', 'tif', 'tiff', 'heic', 'heif'];

    public static function accept(): string
    {
        return '.'.implode(',.', self::TYPES);
    }

    /**
     * @param  array<string, mixed>  $attributes
     *
     * @throws ValidationException When the file is not a photo that can be opened.
     */
    public static function addTo(Site|Series|Post|Section $owner, UploadedFile $upload, string $collection = 'photos', array $attributes = []): Photo
    {
        Validator::make(['upload' => $upload], ['upload' => ['required', File::types(self::TYPES)->max('100mb')]])->validate();

        $path = self::toLocalFile($upload);

        try {
            PhotoDetails::read($path);
        } catch (ImagickException) {
            unlink($path);

            throw ValidationException::withMessages(['upload' => __('validation.image')]);
        }

        return $owner->addPhoto($path, $collection, $attributes);
    }

    /**
     * Copies the upload to a temporary file on this server, also when uploads go straight to a bucket.
     */
    private static function toLocalFile(UploadedFile $upload): string
    {
        $path = sys_get_temp_dir().'/'.Str::uuid().'.'.($upload->guessExtension() ?? $upload->getClientOriginalExtension());
        $stream = $upload instanceof TemporaryUploadedFile ? $upload->readStream() : fopen($upload->getPathname(), 'r');

        file_put_contents($path, $stream);

        if ($upload instanceof TemporaryUploadedFile) {
            $upload->delete();
        }

        return $path;
    }
}
