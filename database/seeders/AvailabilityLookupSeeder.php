<?php

namespace Database\Seeders;

use App\Enums\Availability;
use App\Models\AvailabilityStatus;
use App\Models\TimeSlot;
use Illuminate\Database\Seeder;

class AvailabilityLookupSeeder extends Seeder
{
    public function run(): void
    {
        $slots = [
            'morning' => ['Morning', 8, 12],
            'afternoon' => ['Afternoon', 12, 18],
            'evening' => ['Evening', 18, 24],
        ];

        foreach ($slots as $key => [$name, $startsAt, $endsAt]) {
            TimeSlot::updateOrCreate(['key' => $key], ['name' => $name, 'starts_at_hour' => $startsAt, 'ends_at_hour' => $endsAt]);
        }

        foreach (Availability::cases() as $availability) {
            AvailabilityStatus::updateOrCreate(['key' => $availability->value], ['name' => ucfirst($availability->value)]);
        }
    }
}
