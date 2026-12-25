<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\CategoryImage;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CategoryImage>
 */
class CategoryImageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'image_name' => Str::random(40).'.jpg',
        ];
    }
}
