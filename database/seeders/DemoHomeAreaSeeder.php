<?php

namespace Database\Seeders;

use App\Models\User;
use App\Suggestions\Coordinates;
use Illuminate\Database\Seeder;

/** Spreads the demo people over Antwerp. */
class DemoHomeAreaSeeder extends Seeder
{
    public function run(): void
    {
        $homes = [
            'lisa' => [51.21, 4.42],
            'tom' => [51.23, 4.41],
            'sara' => [51.20, 4.40],
            'jonas' => [51.22, 4.43],
            'amira' => [51.19, 4.42],
            'noah' => [51.22, 4.39],
            'elif' => [51.24, 4.42],
            'mila' => [51.20, 4.44],
        ];

        foreach ($homes as $username => [$latitude, $longitude]) {
            User::where('username', $username)->sole()->setHomeArea(new Coordinates($latitude, $longitude));
        }
    }
}
