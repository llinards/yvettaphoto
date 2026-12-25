<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CategoryImage;
use App\Models\News;
use App\Models\NewsImage;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create(['email' => 'admin@example.com']);
        Category::factory()->has(CategoryImage::factory()->count(10), 'images')->create();
        News::factory()->count(2)->has(NewsImage::factory()->count(2), 'images')->create();
    }
}
