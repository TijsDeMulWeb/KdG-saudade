<?php

namespace App\Enums;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

/** Ages are counted from the birth year alone, so they can be a year off around birthdays. */
enum AgeGroup: string
{
    case Under20 = 'under-20';
    case From20To24 = '20-24';
    case From25To29 = '25-29';
    case From30To39 = '30-39';
    case From40 = '40-plus';
    case Unknown = 'unknown';

    public function label(): string
    {
        return match ($this) {
            self::Under20 => __('Under 20'),
            self::From20To24 => __('20 to 24'),
            self::From25To29 => __('25 to 29'),
            self::From30To39 => __('30 to 39'),
            self::From40 => __('40 and up'),
            self::Unknown => __('Unknown'),
        };
    }

    /** @param Builder<User> $users */
    public function constrain(Builder $users): void
    {
        if ($this === self::Unknown) {
            $users->whereNull('birth_year');

            return;
        }

        [$youngest, $oldest] = match ($this) {
            self::Under20 => [0, 19],
            self::From20To24 => [20, 24],
            self::From25To29 => [25, 29],
            self::From30To39 => [30, 39],
            self::From40 => [40, 150],
        };

        $users->whereBetween('birth_year', [now()->year - $oldest, now()->year - $youngest]);
    }
}
