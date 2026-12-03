<?php

namespace Database\Seeders;

use App\Actions\Badges\AwardBadgesAction;
use App\Actions\Invites\CreateInviteAction;
use App\Enums\RsvpStatus;
use App\Models\Event;
use App\Models\Group;
use App\Models\Invite;
use App\Models\InviteStatus;
use App\Models\SuggestionImpression;
use App\Models\User;
use App\Models\Venue;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

/**
 * A month of made-up history, so dashboards, profiles and "your plans" have something to show,
 * plus a meetup running right now and an invite waiting for Lisa. All relative to the moment of seeding.
 */
class DemoActivitySeeder extends Seeder
{
    /** @var array<string, InviteStatus> */
    protected array $statuses = [];

    public function run(AwardBadgesAction $awardBadges, CreateInviteAction $createInvite): void
    {
        mt_srand(2026);

        $this->seedBirthYears();

        foreach (RsvpStatus::cases() as $status) {
            $this->statuses[$status->value] = $status->status();
        }

        $this->seedHistory();
        $this->seedRunningMeetup();
        $this->seedWaitingInvite($createInvite);

        User::role('user')->get()->each($awardBadges->execute(...));

        mt_srand();
    }

    protected function seedBirthYears(): void
    {
        $ages = ['lisa' => 22, 'tom' => 23, 'sara' => 21, 'jonas' => 27, 'amira' => 19, 'noah' => 34, 'elif' => 26, 'mila' => 41];

        foreach ($ages as $username => $age) {
            User::where('username', $username)->sole()->update(['birth_year' => now()->year - $age]);
        }
    }

    protected function seedHistory(): void
    {
        $people = User::role('user')->orderBy('id')->get();

        foreach (Venue::with(['plan', 'categories'])->orderBy('id')->get() as $venue) {
            // What is coming up has already been suggested in the past days.
            foreach ($venue->events()->upcoming()->limit(2)->get() as $event) {
                $this->seedImpressions($venue, $event, $this->daysUpTo(CarbonImmutable::yesterday()), $people);
            }

            foreach ([26, 19, 12, 5] as $index => $daysAgo) {
                $start = CarbonImmutable::today()->subDays($daysAgo + $venue->id % 3)->setTime(20, 0);
                $category = $venue->categories->values()->get($index % $venue->categories->count());

                $event = $venue->events()->create([
                    'category_id' => $category->id,
                    'title' => "{$category->name} evening",
                    'starts_at' => $start,
                    'ends_at' => $start->addHours(3),
                    'price_in_cents' => 500,
                    'capacity' => 40,
                ]);

                $this->seedImpressions($venue, $event, $this->daysUpTo($event->starts_at), $people);

                if ($index % 2 === $venue->id % 2) {
                    $this->seedPastMeetup($venue, $event, $people);
                }
            }
        }
    }

    /**
     * Paying venues get seen more, which is what they pay for.
     *
     * @param  list<string>  $dates
     * @param  Collection<int, User>  $people
     */
    protected function seedImpressions(Venue $venue, Event $event, array $dates, Collection $people): void
    {
        $reach = 20 + count($venue->plan->features()) * 8;

        foreach ($dates as $date) {
            foreach ($people as $person) {
                if (mt_rand(1, 100) > $reach) {
                    continue;
                }

                SuggestionImpression::create([
                    'user_id' => $person->id,
                    'venue_id' => $venue->id,
                    'event_id' => $event->id,
                    'shown_on' => $date,
                    'promoted' => $venue->plan->features() !== [],
                ]);
            }
        }
    }

    /** @return list<string> The given day and the five before it. */
    protected function daysUpTo(CarbonInterface $last): array
    {
        return array_map(fn (int $daysBefore) => $last->copy()->subDays($daysBefore)->toDateString(), range(0, 5));
    }

    /** @param Collection<int, User> $people */
    protected function seedPastMeetup(Venue $venue, Event $event, Collection $people): void
    {
        $company = $people->sortBy(fn () => mt_rand())->take(mt_rand(3, 4))->values();
        $plannedAt = $event->starts_at->copy()->subDays(2);

        $invite = $this->createMeetup($company->first(), $venue, $event->title, $event->starts_at, $event->ends_at, [
            'event_id' => $event->id,
            'category_id' => $event->category_id,
            'suggested' => true,
            'promoted' => $venue->plan->features() !== [],
        ], $plannedAt);

        foreach ($company as $position => $person) {
            $comes = $position < 2 || mt_rand(1, 100) <= 60;

            $this->addInvitee($invite, $person, $comes ? RsvpStatus::Accepted : RsvpStatus::Declined, $plannedAt, $comes ? $event->starts_at : null);
        }
    }

    protected function seedRunningMeetup(): void
    {
        $venue = Venue::where('name', 'De Dobbelsteen')->sole();
        [$lisa, $tom, $sara] = $this->people(['lisa', 'tom', 'sara']);
        $start = CarbonImmutable::now()->subHour()->startOfHour();

        $invite = $this->createMeetup($tom, $venue, 'Games after class', $start, $start->addHours(5), [
            'group_id' => Group::where('name', 'Kot Antwerpen')->sole()->id,
            'category_id' => $venue->categories()->where('key', 'games')->sole()->id,
            'note' => 'We have the big table in the back.',
        ], $start->subDay());

        $this->addInvitee($invite, $tom, RsvpStatus::Accepted, $start->subDay(), $start);
        $this->addInvitee($invite, $sara, RsvpStatus::Accepted, $start->subDay());
        $this->addInvitee($invite, $lisa, RsvpStatus::Accepted, $start->subDay());
    }

    protected function seedWaitingInvite(CreateInviteAction $createInvite): void
    {
        $event = Event::where('title', 'Jazz trio')->with('venue')->sole();
        [$lisa, $sara, $amira] = $this->people(['lisa', 'sara', 'amira']);

        $createInvite->execute($sara, [
            'group_id' => Group::where('name', 'Kot Antwerpen')->sole()->id,
            'venue_id' => $event->venue_id,
            'event_id' => $event->id,
            'category_id' => $event->category_id,
            'title' => $event->title,
            'location' => $event->venue->name,
            'starts_at' => $event->starts_at,
            'ends_at' => $event->ends_at,
        ], collect([$lisa, $amira]));
    }

    /** @param array<string, mixed> $attributes */
    protected function createMeetup(
        User $organizer,
        Venue $venue,
        string $title,
        CarbonInterface $start,
        CarbonInterface $end,
        array $attributes,
        CarbonInterface $plannedAt,
    ): Invite {
        $invite = new Invite([
            'venue_id' => $venue->id,
            'title' => $title,
            'location' => $venue->name,
            'starts_at' => $start,
            'ends_at' => $end,
            ...$attributes,
        ]);
        $invite->organizer()->associate($organizer);
        $invite->forceFill(['created_at' => $plannedAt])->save();

        return $invite;
    }

    protected function addInvitee(
        Invite $invite,
        User $person,
        RsvpStatus $answer,
        CarbonInterface $answeredAt,
        ?CarbonInterface $checkedInAt = null,
    ): void {
        $invite->invitees()->create([
            'user_id' => $person->id,
            'invite_status_id' => $this->statuses[$answer->value]->id,
            'responded_at' => $answeredAt,
            'checked_in_at' => $checkedInAt,
        ]);
    }

    /**
     * @param  list<string>  $usernames
     * @return list<User>
     */
    protected function people(array $usernames): array
    {
        return array_map(fn (string $username) => User::where('username', $username)->sole(), $usernames);
    }
}
