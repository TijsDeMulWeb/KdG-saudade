<?php

namespace App\Enums;

/** The values match the keys in the availability_statuses lookup table. */
enum Availability: string
{
    case Free = 'free';
    case Maybe = 'maybe';
    case Busy = 'busy';

    public function label(): string
    {
        return __(ucfirst($this->value));
    }

    public function cellClasses(): string
    {
        return match ($this) {
            self::Free => 'bg-emerald-100 text-emerald-900 dark:bg-emerald-900 dark:text-emerald-100',
            self::Maybe => 'bg-amber-100 text-amber-900 dark:bg-amber-900 dark:text-amber-100',
            self::Busy => 'bg-rose-100 text-rose-900 dark:bg-rose-900 dark:text-rose-100',
        };
    }
}
