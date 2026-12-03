<?php

namespace App\Calendar;

use Exception;

/** The message is shown to the owner of the feed. */
class CalendarFeedException extends Exception
{
    public static function invalidUrl(): self
    {
        return new self(__('Use a public https or webcal link.'));
    }

    public static function unreachable(): self
    {
        return new self(__('We could not download this calendar.'));
    }

    public static function tooLarge(): self
    {
        return new self(__('This calendar is too large.'));
    }

    public static function notACalendar(): self
    {
        return new self(__('This link does not contain a calendar we can read.'));
    }
}
