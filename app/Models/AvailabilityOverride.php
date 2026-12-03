<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property string $date Y-m-d
 * @property int $time_slot_id
 * @property int $availability_status_id
 * @property-read AvailabilityStatus $status
 */
#[Fillable(['user_id', 'date', 'time_slot_id', 'availability_status_id'])]
class AvailabilityOverride extends Model
{
    /** @return BelongsTo<AvailabilityStatus, $this> */
    public function status(): BelongsTo
    {
        return $this->belongsTo(AvailabilityStatus::class, 'availability_status_id');
    }

    /** @param Builder<AvailabilityOverride> $query */
    #[Scope]
    protected function betweenDates(Builder $query, string $from, string $until): void
    {
        $query->whereBetween('date', [$from, $until]);
    }
}
