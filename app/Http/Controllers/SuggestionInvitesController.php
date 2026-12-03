<?php

namespace App\Http\Controllers;

use App\Actions\Invites\CreateInviteAction;
use App\Actions\Suggestions\SuggestPlansAction;
use App\Http\Requests\StoreSuggestionInviteRequest;
use App\Models\Group;
use App\Suggestions\Suggestion;
use Illuminate\Http\RedirectResponse;

class SuggestionInvitesController extends Controller
{
    public function store(
        StoreSuggestionInviteRequest $request,
        Group $group,
        SuggestPlansAction $suggestPlans,
        CreateInviteAction $createInvite,
    ): RedirectResponse {
        // Worked out again here, so who is invited never depends on what the browser sends.
        $suggestion = $suggestPlans
            ->execute($group, $request->user())
            ->first(fn (Suggestion $suggestion) => $suggestion->key() === $request->validated('key'));

        if (! $suggestion) {
            return to_route('groups.show', $group)->with('status', __('That suggestion no longer fits. Here are fresh ones.'));
        }

        $existing = $group->invites()
            ->where('venue_id', $suggestion->venue->id)
            ->where('starts_at', $suggestion->startsAt())
            ->forInvitee($request->user())
            ->first();

        if ($existing) {
            return to_route('invites.show', $existing)->with('status', __('This plan already exists.'));
        }

        $invite = $createInvite->execute($request->user(), [
            'group_id' => $group->id,
            'venue_id' => $suggestion->venue->id,
            'event_id' => $suggestion->event?->id,
            'category_id' => $suggestion->category->id,
            'title' => $suggestion->title(),
            'location' => $suggestion->venue->name,
            'starts_at' => $suggestion->startsAt(),
            'ends_at' => $suggestion->endsAt(),
            'suggested' => true,
            'promoted' => $suggestion->promoted,
        ], $suggestion->freeMembers);

        return to_route('invites.show', $invite)->with('status', __('Invites sent.'));
    }
}
