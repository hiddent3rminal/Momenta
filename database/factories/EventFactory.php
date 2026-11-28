<?php

namespace Database\Factories;

use App\Models\Timeline;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'timeline_id' => Timeline::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->optional()->paragraph(),
            'event_date' => fake()->date(),
            'position' => 0,
        ];
    }
}
