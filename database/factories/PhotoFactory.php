<?php

namespace Database\Factories;

use App\Models\Photo;
use App\Models\Series;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * A photo record without files, for pages that only list photos. Use addPhoto() to get real files.
 *
 * @extends Factory<Photo>
 */
class PhotoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'model_type' => (new Series)->getMorphClass(),
            'model_id' => Series::factory(),
            'uuid' => fake()->uuid(),
            'collection_name' => 'photos',
            'name' => fn (array $attributes): string => pathinfo($attributes['file_name'], PATHINFO_FILENAME),
            'width' => 1600,
            'height' => 1067,
            'file_name' => 'photo.jpg',
            'mime_type' => 'image/jpeg',
            'disk' => 'originals',
            'conversions_disk' => 'photos',
            'size' => 1024,
            'manipulations' => [],
            'custom_properties' => [],
            'web_widths' => [480, 1600],
            'generated_conversions' => [],
            'responsive_images' => [],
        ];
    }

    public function cover(): static
    {
        return $this->state(['collection_name' => 'cover']);
    }

    /**
     * Uploaded, but its web sizes are not made yet.
     */
    public function processing(): static
    {
        return $this->state(['web_widths' => null]);
    }
}
