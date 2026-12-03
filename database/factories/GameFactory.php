<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Game> */
class GameFactory extends Factory
{
    public function definition(): array
    {
        return [
            'group_id' => Group::factory(),
            'host_id' => User::factory(),
            'latitude' => 51.2205,
            'longitude' => 4.4024,
        ];
    }
}
