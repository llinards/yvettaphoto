<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'category_slug' => fn (array $attributes) => Str::slug($attributes['name']),
            'description' => fake()->paragraph(),
            'cover_photo_url' => Str::random(40).'.jpg',
        ];
    }
}
