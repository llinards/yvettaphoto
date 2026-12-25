<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Series;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create(['email' => 'admin@example.com']);

        Site::current()->addPhoto($this->photo(2400, 1600), 'cover');

        Series::factory()->count(3)->create()->each(function (Series $series): void {
            $series->addPhoto($this->photo(1200, 1200), 'cover');
            $series->addPhoto($this->photo(1800, 1200));
            $series->addPhoto($this->photo(1200, 1800));
        });

        Post::factory()->count(2)->create()->each(fn (Post $post) => $post->addPhoto($this->photo(1200, 800)));
    }

    private function photo(int $width, int $height): string
    {
        return Storage::disk('local')->path(
            (string) UploadedFile::fake()->image('photo.jpg', $width, $height)->store('uploads', 'local'),
        );
    }
}
