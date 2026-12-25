<?php

namespace App\Services;

use Illuminate\Support\Facades\Image;
use Illuminate\Support\Facades\Storage;

class ImageService
{
    public function cropToSquare(string $path): void
    {
        Image::fromStorage($path, 'public')->cover(600, 600)->quality(85)->storeAs($path, disk: 'public');
    }

    /**
     * @return array{Make?: string, Model?: string, ISOSpeedRatings?: int, FNumber?: string, ExposureTime?: string}
     */
    public function cameraDetails(string $path): array
    {
        $details = @exif_read_data(Storage::disk('public')->path($path));

        return $details ?: [];
    }
}
