<?php

namespace App\Actions\Availability;

use App\Availability\AvailabilityWindow;
use App\Calendar\CalendarFeedException;
use App\Calendar\CalendarFeedFetcher;
use App\Calendar\CalendarFeedParser;
use App\Models\User;

class SyncCalendarFeedAction
{
    public function __construct(
        protected CalendarFeedFetcher $fetcher,
        protected CalendarFeedParser $parser,
    ) {}

    /** A failed sync keeps the busy periods of the last successful one. */
    public function execute(User $user): bool
    {
        if (! $user->hasCalendarFeed()) {
            return false;
        }

        try {
            $periods = $this->parser->busyPeriods(
                $this->fetcher->fetch((string) $user->ics_url),
                AvailabilityWindow::start(),
                AvailabilityWindow::end(),
            );
        } catch (CalendarFeedException $exception) {
            $user->forceFill(['ics_error' => $exception->getMessage()])->save();

            return false;
        }

        $user->getConnection()->transaction(function () use ($user, $periods) {
            $user->busyPeriods()->delete();
            $user->busyPeriods()->createMany($periods);
            $user->forceFill(['ics_synced_at' => now(), 'ics_error' => null])->save();
        });

        return true;
    }
}
