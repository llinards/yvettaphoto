<?php

namespace Database\Seeders;

use App\CategoryImage;
use App\NewsImage;
use App\User;
use App\Category;
use App\News;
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
