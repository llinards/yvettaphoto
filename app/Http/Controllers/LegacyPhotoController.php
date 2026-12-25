<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\RedirectResponse;

/**
 * Sends photo addresses of the old site, still linked from elsewhere, to the photo's new address.
 */
class LegacyPhotoController extends Controller
{
    public function __invoke(string $path): RedirectResponse
    {
        $photo = Photo::ready()->where('legacy_path', "uploads/{$path}")->firstOrFail();

        return redirect()->away($photo->webUrl(), 301);
    }
}
