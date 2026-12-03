<?php

namespace App\Suggestions;

use App\Models\Category;
use App\Models\Event;
use App\Models\TimeSlot;
use App\Models\User;
use App\Models\Venue;
use Carbon\CarbonInterface;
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

    /** Identifies this plan between showing it and inviting people to it. */
    public function key(): string
    {
        return implode(':', [$this->venue->id, $this->event->id ?? 0, $this->date, $this->slot->key]);
    }

    public function startsAt(): CarbonInterface
    {
        return $this->event->starts_at ?? $this->slot->startsOn($this->date);
    }

    public function endsAt(): CarbonInterface
    {
        return $this->event->ends_at ?? $this->slot->endsOn($this->date);
    }

    public function title(): string
    {
        return $this->event->title ?? __('Drop by :venue', ['venue' => $this->venue->name]);
    }

    public function when(): string
    {
        if ($this->event) {
            return $this->event->periodLabel();
        }

        return Carbon::parse($this->date)->translatedFormat('D j M').', '.strtolower(__($this->slot->name));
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
