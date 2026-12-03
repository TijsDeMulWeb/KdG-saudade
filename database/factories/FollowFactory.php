<?php

namespace Database\Factories;

use App\Models\Follow;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Follow> */
class FollowFactory extends Factory
{
    public function definition(): array
    {
        return [
            'follower_id' => User::factory(),
            'followed_id' => User::factory(),
            'accepted_at' => null,
        ];
    }

    public function between(User $follower, User $followed): static
    {
        return $this->state([
            'follower_id' => $follower->id,
            'followed_id' => $followed->id,
        ]);
    }

    public function accepted(): static
    {
        return $this->state(['accepted_at' => now()]);
    }
}
