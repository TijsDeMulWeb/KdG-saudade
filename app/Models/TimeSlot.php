<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $key
 * @property string $name
 * @property int $starts_at_hour
 * @property int $ends_at_hour
 */
#[Fillable(['key', 'name', 'starts_at_hour', 'ends_at_hour'])]
#[WithoutTimestamps]
class TimeSlot extends Model
{
    public function startsOn(string $date): Carbon
    {
        return Carbon::parse($date)->startOfDay()->setTime($this->starts_at_hour, 0);
    }

    /** An end hour of 24 rolls over to midnight of the next day. */
    public function endsOn(string $date): Carbon
    {
        return Carbon::parse($date)->startOfDay()->setTime($this->ends_at_hour, 0);
    }

    public function hasPassedOn(string $date): bool
    {
        return $this->endsOn($date)->isPast();
    }
}
