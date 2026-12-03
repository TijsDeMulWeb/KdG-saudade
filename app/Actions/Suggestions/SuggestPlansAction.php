<?php

namespace App\Actions\Suggestions;

use App\Actions\Availability\CalculateAvailabilityAction;
use App\Availability\AvailabilityWindow;
use App\Enums\Availability;
use App\Models\Category;
use App\Models\Event;
use App\Models\Group;
use App\Models\TimeSlot;
use App\Models\User;
use App\Models\Venue;
use App\Suggestions\Coordinates;
use App\Suggestions\Suggestion;
use App\Suggestions\SuggestionScorer;
use Illuminate\Support\Collection;

class SuggestPlansAction
{
    protected const int MINIMUM_FREE_MEMBERS = 2;

    protected const int MAXIMUM_SUGGESTIONS = 3;

    /** Without opening hours, we only send people to a venue from noon on. */
    protected const array VISIT_SLOTS = ['afternoon', 'evening'];

    public function __construct(
        protected CalculateAvailabilityAction $calculateAvailability,
        protected SuggestionScorer $scorer,
    ) {}

    /** @return Collection<int, Suggestion> The best plans the requester can join, one per venue. */
    public function execute(Group $group, User $requester): Collection
    {
        $members = $group->members()->with('categoryScores')->get();
        $slots = TimeSlot::orderBy('starts_at_hour')->get();
        $availability = $this->calculateAvailability->execute($members, $slots);
        $showsPromotions = ! $requester->can('hidePromotions', User::class);

        $freeIn = function (string $date, Collection $wanted) use ($members, $availability, $requester): ?Collection {
            $free = $members->filter(fn (User $member) => $wanted->isNotEmpty() && $wanted->every(
                fn (TimeSlot $slot) => ($availability[$member->id][$date][$slot->id] ?? null) === Availability::Free,
            ));

            if ($free->count() < self::MINIMUM_FREE_MEMBERS || ! $free->contains($requester)) {
                return null;
            }

            return $free->values();
        };

        return $this->eventSuggestions($slots, $freeIn, $members->count(), $showsPromotions)
            ->concat($this->visitSuggestions($slots, $freeIn, $members, $showsPromotions))
            ->sortBy([
                fn (Suggestion $a, Suggestion $b) => $b->score <=> $a->score,
                fn (Suggestion $a, Suggestion $b) => $b->freeMembers->count() <=> $a->freeMembers->count(),
                fn (Suggestion $a, Suggestion $b) => $a->date <=> $b->date,
            ])
            ->unique(fn (Suggestion $suggestion) => $suggestion->venue->id)
            ->take(self::MAXIMUM_SUGGESTIONS)
            ->values();
    }

    /**
     * @param  Collection<int, TimeSlot>  $slots
     * @param  callable(string, Collection<int, TimeSlot>): ?Collection<int, User>  $freeIn
     * @return Collection<int, Suggestion>
     */
    protected function eventSuggestions(Collection $slots, callable $freeIn, int $memberCount, bool $showsPromotions): Collection
    {
        $events = Event::startingBetween(now(), AvailabilityWindow::end())
            ->with(['venue.plan', 'category'])
            ->orderBy('starts_at')
            ->get();

        $suggestions = collect();

        foreach ($events as $event) {
            $date = $event->starts_at->toDateString();

            $overlapping = $slots->filter(
                fn (TimeSlot $slot) => $event->starts_at < $slot->endsOn($date) && $event->ends_at > $slot->startsOn($date),
            )->values();

            $free = $freeIn($date, $overlapping);

            if (! $free || $event->capacity < $free->count()) {
                continue;
            }

            $suggestion = $this->suggestion($event->venue, $event, $event->category, $date, $overlapping->first(), $free, $memberCount, $showsPromotions);

            if ($suggestion && $suggestion->preference >= SuggestionScorer::MINIMUM_PREFERENCE) {
                $suggestions->push($suggestion);
            }
        }

        return $suggestions;
    }

    /**
     * Venues in categories the group likes, for when no event fits.
     *
     * @param  Collection<int, TimeSlot>  $slots
     * @param  callable(string, Collection<int, TimeSlot>): ?Collection<int, User>  $freeIn
     * @param  Collection<int, User>  $members
     * @return Collection<int, Suggestion>
     */
    protected function visitSuggestions(Collection $slots, callable $freeIn, Collection $members, bool $showsPromotions): Collection
    {
        $venues = Venue::with(['plan', 'categories'])->get();
        $visitSlots = $slots->whereIn('key', self::VISIT_SLOTS);
        $suggestions = collect();

        foreach (AvailabilityWindow::dates() as $date) {
            foreach ($visitSlots as $slot) {
                $free = $slot->hasPassedOn($date) ? null : $freeIn($date, collect([$slot]));

                if (! $free) {
                    continue;
                }

                foreach ($venues as $venue) {
                    $category = $venue->categories
                        ->sortByDesc(fn (Category $category) => $this->preference($free, $category))
                        ->first();

                    if (! $category || $this->preference($free, $category) <= SuggestionScorer::NEUTRAL_PREFERENCE) {
                        continue;
                    }

                    $suggestions->push($this->suggestion($venue, null, $category, $date, $slot, $free, $members->count(), $showsPromotions));
                }
            }
        }

        return $suggestions->filter()->values();
    }

    /** @param  Collection<int, User>  $free */
    protected function suggestion(
        Venue $venue,
        ?Event $event,
        Category $category,
        string $date,
        ?TimeSlot $slot,
        Collection $free,
        int $memberCount,
        bool $showsPromotions,
    ): ?Suggestion {
        if (! $slot) {
            return null;
        }

        $preference = $this->preference($free, $category);
        $kilometers = $this->averageDistance($free, $venue->location());
        $boost = $showsPromotions ? $this->scorer->boost($venue->plan) : 0.0;
        $score = $this->scorer->score($preference, $free->count() / $memberCount, $kilometers, $event === null, $boost);

        return new Suggestion($venue, $event, $category, $date, $slot, $free, $memberCount, $preference, $kilometers, $boost > 0, $score);
    }

    /** @param  Collection<int, User>  $members */
    protected function preference(Collection $members, Category $category): float
    {
        $scores = $members->map(
            fn (User $member) => $member->categoryScores->firstWhere('category_id', $category->id)->score ?? 0,
        );

        return $this->scorer->preference(array_values($scores->all()));
    }

    /** @param  Collection<int, User>  $members */
    protected function averageDistance(Collection $members, Coordinates $destination): ?float
    {
        $distances = $members
            ->map(fn (User $member) => $member->homeArea()?->kilometersTo($destination))
            ->reject(fn (?float $distance) => $distance === null);

        return $distances->isEmpty() ? null : (float) $distances->avg();
    }
}
