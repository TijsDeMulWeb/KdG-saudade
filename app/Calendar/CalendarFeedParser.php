<?php

namespace App\Calendar;

use DateTimeZone;
use Illuminate\Support\Carbon;
use Sabre\VObject\Component\VCalendar;
use Sabre\VObject\Component\VEvent;
use Sabre\VObject\Property;
use Sabre\VObject\Property\ICalendar\DateTime;
use Sabre\VObject\Property\ICalendar\Duration;
use Sabre\VObject\Reader;
use Throwable;

class CalendarFeedParser
{
    /**
     * Events marked as free or cancelled don't make someone busy.
     *
     * @return list<array{starts_at: Carbon, ends_at: Carbon}> In the application timezone.
     */
    public function busyPeriods(string $contents, Carbon $from, Carbon $until): array
    {
        $timezone = new DateTimeZone(config()->string('app.timezone'));

        try {
            $calendar = Reader::read($contents, Reader::OPTION_FORGIVING);

            if (! $calendar instanceof VCalendar) {
                throw CalendarFeedException::notACalendar();
            }

            $this->removeHighFrequencyEvents($calendar);

            $periods = [];

            foreach ($calendar->expand($from, $until, $timezone)->select('VEVENT') as $event) {
                if (! $event instanceof VEvent || ! $this->takesUpTime($event)) {
                    continue;
                }

                $period = $this->period($event, $timezone);

                if ($period && $period['ends_at']->gt($period['starts_at'])) {
                    $periods[] = $period;
                }
            }

            return $periods;
        } catch (CalendarFeedException $exception) {
            throw $exception;
        } catch (Throwable) {
            throw CalendarFeedException::notACalendar();
        }
    }

    /**
     * Rules repeating every second or minute would take forever to expand.
     *
     * @param  VCalendar<mixed>  $calendar
     */
    protected function removeHighFrequencyEvents(VCalendar $calendar): void
    {
        foreach ($calendar->select('VEVENT') as $event) {
            if ($event instanceof VEvent && preg_match('/FREQ=(SECONDLY|MINUTELY)/i', $this->value($event, 'RRULE'))) {
                $calendar->remove($event);
            }
        }
    }

    /** @param  VEvent<mixed>  $event */
    protected function takesUpTime(VEvent $event): bool
    {
        return strtoupper($this->value($event, 'TRANSP')) !== 'TRANSPARENT'
            && strtoupper($this->value($event, 'STATUS')) !== 'CANCELLED';
    }

    /** @param  VEvent<mixed>  $event */
    protected function value(VEvent $event, string $name): string
    {
        $property = $event->select($name)[0] ?? null;

        return $property instanceof Property ? (string) $property : '';
    }

    /**
     * @param  VEvent<mixed>  $event
     * @return array{starts_at: Carbon, ends_at: Carbon}|null
     */
    protected function period(VEvent $event, DateTimeZone $timezone): ?array
    {
        $startProperty = $event->select('DTSTART')[0] ?? null;
        $endProperty = $event->select('DTEND')[0] ?? null;
        $duration = $event->select('DURATION')[0] ?? null;

        if (! $startProperty instanceof DateTime) {
            return null;
        }

        $start = $this->localTime($startProperty, $timezone);

        if (! $start) {
            return null;
        }

        $end = $endProperty instanceof DateTime ? $this->localTime($endProperty, $timezone) : null;

        if (! $end && $duration instanceof Duration) {
            $end = $start->copy()->add($duration->getDateInterval());
        }

        /** An all day event without an end takes the whole day. */
        if (! $end) {
            $end = $startProperty->hasTime() ? $start->copy() : $start->copy()->addDay();
        }

        return ['starts_at' => $start, 'ends_at' => $end];
    }

    /** @param  DateTime<mixed>  $property */
    protected function localTime(DateTime $property, DateTimeZone $timezone): ?Carbon
    {
        $dateTime = $property->getDateTime($timezone);

        return $dateTime ? Carbon::instance($dateTime)->setTimezone($timezone) : null;
    }
}
