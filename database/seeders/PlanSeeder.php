<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            'venue-standard' => ['venue', 'Standard', 0, false],
            'venue-simple' => ['venue', 'Simple', 4495, false],
            'venue-plus' => ['venue', 'Plus', 8995, true],
            'user-standard' => ['user', 'Standard', 0, false],
            'user-premium' => ['user', 'Premium', 495, false],
        ];

        foreach ($plans as $key => [$audience, $name, $price, $allowsGroupOffers]) {
            Plan::updateOrCreate(['key' => $key], [
                'audience' => $audience,
                'name' => $name,
                'price_in_cents' => $price,
                'allows_group_offers' => $allowsGroupOffers,
            ]);
        }
    }
}
