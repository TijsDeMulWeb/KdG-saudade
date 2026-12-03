<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A suggestion someone saw, counted once a day.
 *
 * @property int $id
 * @property int $user_id
 * @property int|null $group_id
 * @property int $venue_id
 * @property int|null $event_id
 * @property string $shown_on Y-m-d
 * @property bool $promoted
 * @property-read User $user
 */
#[Fillable(['user_id', 'group_id', 'venue_id', 'event_id', 'shown_on', 'promoted'])]
class SuggestionImpression extends Model
{
    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @param Builder<SuggestionImpression> $query */
    #[Scope]
    protected function since(Builder $query, CarbonInterface $from): void
    {
        $query->where('shown_on', '>=', $from->toDateString());
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['promoted' => 'boolean'];
    }
}
