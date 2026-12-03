<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/** Data the application can't work without, also used by the tests. */
class ReferenceDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            AvailabilityLookupSeeder::class,
            IdeaSeeder::class,
            PlanSeeder::class,
            InviteStatusSeeder::class,
            BadgeSeeder::class,
            CardTypeSeeder::class,
        ]);
    }
}
