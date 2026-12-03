<?php

namespace App\Statistics;

use App\Enums\AgeGroup;
use App\Enums\RsvpStatus;
use App\Models\Event;
use App\Models\Invite;
use App\Models\Invitee;
use App\Models\SuggestionImpression;
use App\Models\Venue;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * What happened for a venue in the last number of days, today included.
 *
 * - shown: suggestions seen, counted once per person, group, event and day
 * - plans: invites made for the venue
 * - invited: people asked along, organizers not counted
 * - accepted: how many of those said yes
 */
class VenueStatistics
{
    protected CarbonImmutable $from;

    public function __construct(protected Venue $venue, protected int $days)
    {
        $this->from = CarbonImmutable::today()->subDays($days - 1);
    }

    /** @return array{shown: int, plans: int, invited: int, accepted: int} */
    public function totals(): array
    {
        return [
            'shown' => $this->impressions()->count(),
            'plans' => $this->plans()->count(),
            'invited' => $this->guests()->count(),
            'accepted' => $this->guests()->withStatus(RsvpStatus::Accepted)->count(),
        ];
    }

    /** @return Collection<int, Event> Events still running or ending within the period. */
    public function perEvent(): Collection
    {
        return $this->venue->events()
            ->where('ends_at', '>=', $this->from)
            ->withCount([
                'impressions' => fn (Builder $impressions) => $impressions->where('shown_on', '>=', $this->from->toDateString()),
                'invites' => fn (Builder $invites) => $invites->where('created_at', '>=', $this->from),
                'invitees as accepted_count' => fn (Builder $invitees) => $invitees
                    ->where('invites.created_at', '>=', $this->from)
                    ->whereRelation('status', 'key', RsvpStatus::Accepted->value)
                    ->whereHas('invite', fn (Builder $invite) => $invite->whereColumn('invites.organizer_id', '!=', 'invitees.user_id')),
            ])
            ->orderBy('starts_at')
            ->get();
    }

    /** @return array<string, array{shown: int, plans: int, accepted: int}> Keyed by date, oldest first. */
    public function perDay(): array
    {
        $shown = $this->countPerDate($this->impressions(), 'date(shown_on)');
        $plans = $this->countPerDate($this->plans(), 'date(created_at)');
        $accepted = $this->countPerDate($this->guests()->withStatus(RsvpStatus::Accepted), 'date(responded_at)');

        $days = [];

        foreach (range(0, $this->days - 1) as $offset) {
            $date = $this->from->addDays($offset)->toDateString();

            $days[$date] = [
                'shown' => $shown[$date] ?? 0,
                'plans' => $plans[$date] ?? 0,
                'accepted' => $accepted[$date] ?? 0,
            ];
        }

        return $days;
    }

    /** @return list<array{label: string, shown: int, accepted: int}> */
    public function perAgeGroup(): array
    {
        return array_map(fn (AgeGroup $group) => [
            'label' => $group->label(),
            'shown' => $this->impressions()->whereHas('user', $group->constrain(...))->count(),
            'accepted' => $this->guests()->withStatus(RsvpStatus::Accepted)->whereHas('user', $group->constrain(...))->count(),
        ], AgeGroup::cases());
    }

    public static function percentage(int $part, int $whole): string
    {
        return $whole === 0 ? '-' : round($part / $whole * 100).'%';
    }

    /** @return Builder<SuggestionImpression> */
    protected function impressions(): Builder
    {
        return SuggestionImpression::where('venue_id', $this->venue->id)->since($this->from);
    }

    /** @return Builder<Invite> */
    protected function plans(): Builder
    {
        return Invite::where('venue_id', $this->venue->id)->where('created_at', '>=', $this->from);
    }

    /** @return Builder<Invitee> */
    protected function guests(): Builder
    {
        return Invitee::guests()->whereHas('invite', fn (Builder $invite) => $invite
            ->where('venue_id', $this->venue->id)
            ->where('created_at', '>=', $this->from));
    }

    /**
     * @param  Builder<SuggestionImpression>|Builder<Invite>|Builder<Invitee>  $query
     * @param  literal-string  $date  The SQL expression to group by.
     * @return array<string, int>
     */
    protected function countPerDate(Builder $query, string $date): array
    {
        return $query
            ->selectRaw("{$date} as day, count(*) as total")
            ->groupByRaw($date)
            ->toBase()
            ->get()
            ->mapWithKeys(fn (object $row) => [(string) $row->day => (int) $row->total])
            ->all();
    }
}
