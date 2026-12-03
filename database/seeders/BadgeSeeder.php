<?php

namespace Database\Seeders;

use App\Enums\BadgeMetric;
use App\Models\Badge;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            ['first-plan', 'First plan', 'Joined a plan with friends.', 'sparkles', BadgeMetric::PlansJoined, 1],
            ['planner', 'Planner', 'Organised 5 meetups.', 'calendar-days', BadgeMetric::MeetupsOrganised, 5],
            ['always-there', 'Always there', 'Checked in 5 times.', 'map-pin', BadgeMetric::CheckIns, 5],
            ['explorer', 'Explorer', 'Tried 5 kinds of outings.', 'globe-europe-africa', BadgeMetric::CategoriesExplored, 5],
        ];

        foreach ($badges as [$key, $name, $description, $icon, $metric, $threshold]) {
            Badge::updateOrCreate(['key' => $key], compact('name', 'description', 'icon', 'metric', 'threshold'));
        }
    }
}
