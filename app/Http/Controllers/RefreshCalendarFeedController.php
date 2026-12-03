<?php

namespace App\Http\Controllers;

use App\Actions\Availability\SyncCalendarFeedAction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RefreshCalendarFeedController extends Controller
{
    public function __invoke(Request $request, SyncCalendarFeedAction $syncCalendarFeed): RedirectResponse
    {
        $synced = $syncCalendarFeed->execute($request->user());

        return to_route('availability.index')
            ->with('status', $synced ? __('Calendar refreshed.') : __('Refreshing the calendar failed.'));
    }
}
