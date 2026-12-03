<?php

namespace App\Http\Controllers;

use App\Actions\Availability\SyncCalendarFeedAction;
use App\Http\Requests\UpdateCalendarFeedRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CalendarFeedsController extends Controller
{
    public function update(UpdateCalendarFeedRequest $request, SyncCalendarFeedAction $syncCalendarFeed): RedirectResponse
    {
        $user = $request->user();

        $user->busyPeriods()->delete();
        $user->forceFill([
            'ics_url' => $request->validated('ics_url'),
            'ics_synced_at' => null,
            'ics_error' => null,
        ])->save();

        $synced = $syncCalendarFeed->execute($user);

        return to_route('availability.index')
            ->with('status', $synced ? __('Calendar linked.') : __('Link saved, but the first sync failed.'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        $user->busyPeriods()->delete();
        $user->forceFill(['ics_url' => null, 'ics_synced_at' => null, 'ics_error' => null])->save();

        return to_route('availability.index')->with('status', __('Calendar removed.'));
    }
}
