<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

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
 */
#[Fillable(['user_id', 'group_id', 'venue_id', 'event_id', 'shown_on', 'promoted'])]
class SuggestionImpression extends Model
{
    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['promoted' => 'boolean'];
    }
}
