<?php

namespace App\Support\Photos;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/**
 * An uploaded photo waiting for its form to be saved. The browser only holds an encrypted
 * reference, so it can never point at another file.
 */
class TemporaryUpload
{
    public static function store(UploadedFile $file): string
    {
        return Crypt::encryptString((string) $file->store('uploads', 'local'));
    }

    public static function path(string $reference): string
    {
        $path = self::decrypt($reference);

        if ($path === null || Storage::disk('local')->missing($path)) {
            throw ValidationException::withMessages(['photo' => 'Bilde vairs nav pieejama. Pievieno to vēlreiz.']);
        }

        return Storage::disk('local')->path($path);
    }

    public static function forget(string $reference): void
    {
        $path = self::decrypt($reference);

        if ($path !== null) {
            Storage::disk('local')->delete($path);
        }
    }

    private static function decrypt(string $reference): ?string
    {
        try {
            return Crypt::decryptString($reference);
        } catch (DecryptException) {
            return null;
        }
    }
}
