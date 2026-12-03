<?php

namespace App\Availability;

use Illuminate\Support\Carbon;

/** The period people can plan in: today and the 13 days after it. */
class AvailabilityWindow
{
    public const int DAYS = 14;

    public static function start(): Carbon
    {
        return Carbon::today();
    }

    public static function end(): Carbon
    {
        return self::start()->addDays(self::DAYS);
    }

    /** @return list<string> Dates as Y-m-d. */
    public static function dates(): array
    {
        return array_map(
            fn (int $day) => self::start()->addDays($day)->toDateString(),
            range(0, self::DAYS - 1),
        );
    }
}
