<?php

namespace Database\Factories;

use App\Models\Friendship;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Friendship> */
class FriendshipFactory extends Factory
{
    public function definition(): array
    {
        return [
            'requester_id' => User::factory(),
            'addressee_id' => User::factory(),
            'accepted_at' => null,
        ];
    }

    public function accepted(): static
    {
        return $this->state(['accepted_at' => now()]);
    }
}
