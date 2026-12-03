<?php

namespace App\Actions\Suggestions;

use App\Models\Group;
use App\Models\SuggestionImpression;
use App\Models\User;
use App\Suggestions\Suggestion;
use Illuminate\Support\Collection;

class LogImpressionsAction
{
    /**
     * Counts a suggestion once per person, group and day, so refreshing doesn't inflate venue statistics.
     *
     * @param  Collection<int, Suggestion>  $suggestions
     */
    public function execute(Group $group, User $viewer, Collection $suggestions): void
    {
        foreach ($suggestions as $suggestion) {
            SuggestionImpression::firstOrCreate(
                [
                    'user_id' => $viewer->id,
                    'group_id' => $group->id,
                    'venue_id' => $suggestion->venue->id,
                    'event_id' => $suggestion->event?->id,
                    'shown_on' => today()->toDateString(),
                ],
                ['promoted' => $suggestion->promoted],
            );
        }
    }
}
