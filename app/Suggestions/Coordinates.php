<?php

namespace App\Suggestions;

class Coordinates
{
    protected const float EARTH_RADIUS_IN_KM = 6371.0;

    public function __construct(
        public readonly float $latitude,
        public readonly float $longitude,
    ) {}

    /** Great circle distance (haversine). */
    public function kilometersTo(Coordinates $other): float
    {
        $latitude = deg2rad($other->latitude - $this->latitude);
        $longitude = deg2rad($other->longitude - $this->longitude);

        $a = sin($latitude / 2) ** 2
            + cos(deg2rad($this->latitude)) * cos(deg2rad($other->latitude)) * sin($longitude / 2) ** 2;

        return 2 * self::EARTH_RADIUS_IN_KM * asin(min(1, sqrt($a)));
    }
}
