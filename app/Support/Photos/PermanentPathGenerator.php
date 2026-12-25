<?php

namespace App\Support\Photos;

use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\Support\PathGenerator\DefaultPathGenerator;

/**
 * Paths depend only on the photo's own identifier, so renaming a series never moves a file.
 */
class PermanentPathGenerator extends DefaultPathGenerator
{
    protected function getBasePath(Media $media): string
    {
        return $media->uuid;
    }
}
