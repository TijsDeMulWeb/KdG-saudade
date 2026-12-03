<?php

namespace App\Enums;

enum CardKind: string
{
    case Number = 'number';
    case Skip = 'skip';
    case Reverse = 'reverse';
    case DrawTwo = 'draw-two';
    case Round = 'round';
    case Wild = 'wild';
    case WildDrawFour = 'wild-draw-four';

    public function isWild(): bool
    {
        return in_array($this, [self::Wild, self::WildDrawFour], true);
    }

    public function label(): string
    {
        return match ($this) {
            self::Number => __('Number'),
            self::Skip => __('Skip'),
            self::Reverse => __('Reverse'),
            self::DrawTwo => __('Draw two'),
            self::Round => __('Round'),
            self::Wild => __('Pick colour'),
            self::WildDrawFour => __('Pick colour, draw four'),
        };
    }
}
