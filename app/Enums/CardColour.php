<?php

namespace App\Enums;

enum CardColour: string
{
    case Red = 'red';
    case Teal = 'teal';
    case Ochre = 'ochre';
    case Blue = 'blue';

    public function label(): string
    {
        return match ($this) {
            self::Red => __('Red'),
            self::Teal => __('Teal'),
            self::Ochre => __('Ochre'),
            self::Blue => __('Blue'),
        };
    }
}
