<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property CarbonImmutable $starts_at
 * @property CarbonImmutable $ends_at
 */
#[Fillable(['user_id', 'starts_at', 'ends_at'])]
class BusyPeriod extends Model
{
    /** @param Builder<BusyPeriod> $query */
    #[Scope]
    protected function overlapping(Builder $query, Carbon $from, Carbon $until): void
    {
        $query->where('starts_at', '<', $until)->where('ends_at', '>', $from);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }
}
