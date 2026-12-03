<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $key
 * @property string $audience
 * @property string $name
 * @property int $price_in_cents
 * @property bool $allows_group_offers
 */
#[Fillable(['key', 'audience', 'name', 'price_in_cents', 'allows_group_offers'])]
#[WithoutTimestamps]
class Plan extends Model
{
    public static string $defaultVenuePlan = 'venue-standard';

    public static function findByKey(string $key): self
    {
        return self::where('key', $key)->sole();
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['allows_group_offers' => 'boolean'];
    }
}
