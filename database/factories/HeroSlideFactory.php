<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(6),
            'description' => fake()->sentence(14),
            'image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9a1?auto=format&fit=crop&w=1600&q=80',
            'button_text' => 'Selengkapnya',
            'button_url' => '/profil',
            'sort_order' => fake()->numberBetween(0, 10),
            'is_active' => true,
        ];
    }
}
