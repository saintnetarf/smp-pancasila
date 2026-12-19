<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);
        $start = fake()->dateTimeBetween('-1 month', '+2 months');

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'description' => fake()->paragraph(),
            'location' => 'SMP Pancasila',
            'starts_at' => $start,
            'ends_at' => (clone $start)->modify('+2 hours'),
            'is_published' => true,
        ];
    }
}
