<?php

namespace Database\Factories;

use App\Models\Plan;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Venue>
 */
class VenueFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->venue(),
            'name' => fake()->company(),
            'description' => fake()->sentence(),
            'address' => fake()->streetAddress(),
            'latitude' => 51.2194,
            'longitude' => 4.4025,
        ];
    }

    public function onPlan(string $key): static
    {
        return $this->state(fn () => ['plan_id' => Plan::findByKey($key)->id]);
    }
}
