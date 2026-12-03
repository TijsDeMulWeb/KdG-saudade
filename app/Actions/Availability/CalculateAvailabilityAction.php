<?php

namespace App\Actions\Availability;

use App\Availability\AvailabilityWindow;
use App\Enums\Availability;
use App\Models\AvailabilityOverride;
use App\Models\BusyPeriod;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Support\Collection;

class CalculateAvailabilityAction
{
    /**
     * @param  Collection<int, User>  $users
     * @param  Collection<int, TimeSlot>  $slots
     * @return array<int, array<string, array<int, Availability>>> Keyed by user id, date and slot id.
     */
    public function execute(Collection $users, Collection $slots): array
    {
        $dates = AvailabilityWindow::dates();
        $userIds = $users->pluck('id');

        $busyPeriods = BusyPeriod::whereIn('user_id', $userIds)
            ->overlapping(AvailabilityWindow::start(), AvailabilityWindow::end())
            ->orderBy('starts_at')
            ->get()
            ->groupBy('user_id');

        $overrides = AvailabilityOverride::whereIn('user_id', $userIds)
            ->betweenDates($dates[0], $dates[count($dates) - 1])
            ->with('status')
            ->get()
            ->keyBy(fn (AvailabilityOverride $override) => "{$override->user_id}|{$override->date}|{$override->time_slot_id}");

        $availability = [];

        foreach ($users as $user) {
            foreach ($dates as $date) {
                foreach ($slots as $slot) {
                    $override = $overrides->get("{$user->id}|{$date}|{$slot->id}");

                    $availability[$user->id][$date][$slot->id] = $override
                        ? $override->status->availability()
                        : $this->fromBusyPeriods($busyPeriods->get($user->id, collect()), $slot, $date);
                }
            }
        }

        return $availability;
    }

    /**
     * Busy when more than half of the slot is taken, maybe when partly taken.
     *
     * @param  Collection<int, BusyPeriod>  $periods  Ordered by start.
     */
    protected function fromBusyPeriods(Collection $periods, TimeSlot $slot, string $date): Availability
    {
        $slotStart = $slot->startsOn($date)->getTimestamp();
        $slotEnd = $slot->endsOn($date)->getTimestamp();

        $busySeconds = 0;
        $coveredUntil = $slotStart;

        foreach ($periods as $period) {
            $start = max($period->starts_at->getTimestamp(), $coveredUntil);
            $end = min($period->ends_at->getTimestamp(), $slotEnd);

            if ($end <= $start) {
                continue;
            }

            $busySeconds += $end - $start;
            $coveredUntil = $end;
        }

        if ($busySeconds === 0) {
            return Availability::Free;
        }

        return $busySeconds * 2 > $slotEnd - $slotStart
            ? Availability::Busy
            : Availability::Maybe;
    }
}
