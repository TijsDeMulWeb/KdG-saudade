<?php

namespace Database\Seeders;

use App\Availability\AvailabilityWindow;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Busy periods relative to today, so the demo group always has a mixed grid. */
class DemoAvailabilitySeeder extends Seeder
{
    public function run(): void
    {
        /** Per person: [every nth day, offset, from hour, until hour] */
        $routines = [
            'lisa' => [[2, 0, 9, 17], [5, 2, 19, 23]],
            'tom' => [[3, 0, 8, 16], [4, 1, 18, 22]],
            'sara' => [[2, 1, 13, 18], [6, 3, 18, 24]],
            'jonas' => [[3, 2, 9, 12], [3, 1, 19, 22]],
            'amira' => [[4, 0, 12, 14], [5, 4, 8, 23]],
        ];

        foreach ($routines as $username => $periods) {
            $user = User::where('username', $username)->sole();

            foreach ($periods as [$every, $offset, $from, $until]) {
                for ($day = $offset; $day < AvailabilityWindow::DAYS; $day += $every) {
                    $date = AvailabilityWindow::start()->addDays($day);

                    $user->busyPeriods()->create([
                        'starts_at' => $date->copy()->setTime($from, 0),
                        'ends_at' => $date->copy()->setTime($until, 0),
                    ]);
                }
            }
        }
    }
}
