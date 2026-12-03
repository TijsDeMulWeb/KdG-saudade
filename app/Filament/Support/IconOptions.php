<?php

namespace App\Filament\Support;

/** Heroicons the app can draw. A free text field would let a typo break every page showing it. */
class IconOptions
{
    protected const array NAMES = [
        'academic-cap', 'arrow-trending-up', 'beaker', 'bolt', 'book-open', 'building-library', 'building-storefront',
        'cake', 'calendar-days', 'camera', 'chat-bubble-left-right', 'film', 'fire', 'gift', 'globe-europe-africa', 'heart',
        'map', 'map-pin', 'microphone', 'musical-note', 'paint-brush', 'photo', 'puzzle-piece', 'question-mark-circle',
        'sparkles', 'star', 'sun', 'trophy', 'ticket', 'user-group',
    ];

    /** @return array<string, string> */
    public static function all(): array
    {
        return array_combine(self::NAMES, self::NAMES);
    }
}
