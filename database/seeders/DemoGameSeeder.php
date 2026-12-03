<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Tom waits at a table in Café Het Vierde Glas, for the next three hours. */
class DemoGameSeeder extends Seeder
{
    public function run(): void
    {
        Game::create([
            'group_id' => Group::where('name', 'Kot Antwerpen')->sole()->id,
            'host_id' => User::where('username', 'tom')->sole()->id,
            'latitude' => 51.2205,
            'longitude' => 4.4024,
        ]);
    }
}
