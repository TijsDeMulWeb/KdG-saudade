<?php

namespace App\Suggestions;

use App\Models\Category;
use App\Models\Event;
use App\Models\TimeSlot;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/** Either an event, or dropping by a venue in a time slot. */
class Suggestion
{
    /** @param  Collection<int, User>  $freeMembers */
    public function __construct(
        public readonly Venue $venue,
        public readonly ?Event $event,
        public readonly Category $category,
        public readonly string $date,
        public readonly TimeSlot $slot,
        public readonly Collection $freeMembers,
        public readonly int $memberCount,
        public readonly float $preference,
        public readonly ?float $kilometers,
        public readonly bool $promoted,
        public readonly float $score,
    ) {}

    public function title(): string
    {
        return $this->event->title ?? __('Drop by :venue', ['venue' => $this->venue->name]);
    }

    public function when(): string
    {
        if ($this->event) {
            return $this->event->periodLabel();
        }

        return Carbon::parse($this->date)->format('D j M').', '.strtolower(__($this->slot->name));
    }

    /** @return list<string> Why this was picked, in plain words. */
    public function reasons(): array
    {
        $reasons = [__(':free of :total are free', ['free' => $this->freeMembers->count(), 'total' => $this->memberCount])];

        $reasons[] = $this->preferenceReason();

        if ($this->kilometers !== null) {
            $reasons[] = __(':km km from home on average', ['km' => number_format($this->kilometers, 1)]);
        }

        if ($this->promoted) {
            $reasons[] = __('promoted');
        }

        return $reasons;
    }

    protected function preferenceReason(): string
    {
        $category = strtolower(__($this->category->name));

        if ($this->preference >= 0.75) {
            return __('the group loves :category', ['category' => $category]);
        }

        if ($this->preference > SuggestionScorer::NEUTRAL_PREFERENCE) {
            return __('the group likes :category', ['category' => $category]);
        }

        return __(':category could be something new', ['category' => ucfirst($category)]);
    }
}
