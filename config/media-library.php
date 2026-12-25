<?php

use App\Models\Photo;
use App\Support\Photos\PermanentPathGenerator;

return [

    /*
    |--------------------------------------------------------------------------
    | Disks
    |--------------------------------------------------------------------------
    |
    | Originals are private. Visitors only ever receive the web sizes that the
    | MakeWebSizes job makes from them. On Laravel Cloud, attach two buckets
    | with these disk names.
    |
    */

    'disk_name' => 'originals',

    'conversions_disk_name' => 'photos',

    'max_file_size' => 1024 * 1024 * 100,

    'media_model' => Photo::class,

    'path_generator' => PermanentPathGenerator::class,

];
