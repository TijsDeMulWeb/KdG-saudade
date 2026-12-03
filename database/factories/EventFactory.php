<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Event;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'venue_id' => Venue::factory(),
            'category_id' => fn () => Category::where('key', 'quiz')->sole()->id,
            'title' => fake()->sentence(3),
            'starts_at' => now()->addDay()->setTime(20, 0),
            'ends_at' => now()->addDay()->setTime(23, 0),
            'price_in_cents' => 500,
            'capacity' => 40,
        ];
    }
}
