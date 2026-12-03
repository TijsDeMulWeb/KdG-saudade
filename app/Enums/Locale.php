<?php

namespace App\Enums;

/** The languages people can read Saudade in. */
enum Locale: string
{
    case English = 'en';
    case Dutch = 'nl';

    /** Always in its own language, so it can be found by someone who reads nothing else. */
    public function label(): string
    {
        return match ($this) {
            self::English => 'English',
            self::Dutch => 'Nederlands',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
