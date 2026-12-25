<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Livewire\Features\SupportFileUploads\FileUploadConfiguration;

/**
 * Livewire does this itself for uploads on this computer, but not for uploads that go straight to a bucket.
 */
#[Signature('photos:delete-old-uploads')]
#[Description('Delete uploads older than a day that never became a photo')]
class DeleteOldUploads extends Command
{
    public function handle(): int
    {
        $uploads = FileUploadConfiguration::storage();
        $yesterday = now()->subDay()->timestamp;

        $old = collect($uploads->allFiles(FileUploadConfiguration::path(withS3Root: false)))
            ->filter(fn (string $path): bool => $uploads->lastModified($path) < $yesterday);

        $uploads->delete($old->all());
        $this->info("Deleted {$old->count()} old uploads.");

        return self::SUCCESS;
    }
}
