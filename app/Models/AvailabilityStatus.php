<?php

namespace App\Models;

use App\Enums\Availability;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $key
 * @property string $name
 */
#[Fillable(['key', 'name'])]
#[WithoutTimestamps]
class AvailabilityStatus extends Model
{
    public static function forAvailability(Availability $availability): self
    {
        return self::where('key', $availability->value)->sole();
    }

    public function availability(): Availability
    {
        return Availability::from($this->key);
    }
}
