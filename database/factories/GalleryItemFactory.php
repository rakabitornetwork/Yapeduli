<?php

namespace Database\Factories;

use App\Models\GalleryItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GalleryItem>
 */
class GalleryItemFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'caption' => fake()->sentence(),
            'category' => fake()->randomElement(['Penghijauan', 'Bersih Pantai', 'Edukasi']),
            'image' => 'gallery/'.fake()->uuid().'.jpg',
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
