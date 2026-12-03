<?php

use App\Enums\RsvpStatus;
use App\Models\Event;
use App\Models\Invite;
use App\Models\SuggestionImpression;
use App\Models\User;
use App\Models\Venue;
use App\Statistics\VenueStatistics;
use Livewire\Livewire;

function venueWithActivity(string $plan): Venue
{
    $venue = Venue::factory()->onPlan($plan)->create();
    $event = Event::factory()->for($venue)->create(['title' => 'Big quiz']);

    $organizer = User::factory()->create(['birth_year' => now()->year - 22]);
    $yes = User::factory()->create(['birth_year' => now()->year - 33]);
    $no = User::factory()->create();

    foreach ([$organizer, $yes, $no, $organizer] as $index => $viewer) {
        SuggestionImpression::create([
            'user_id' => $viewer->id, 'venue_id' => $venue->id, 'event_id' => $event->id,
            'shown_on' => today()->subDays($index === 3 ? 10 : 0)->toDateString(), 'promoted' => true,
        ]);
    }

    $invite = Invite::factory()->by($organizer)->inviting($yes, RsvpStatus::Accepted)->inviting($no, RsvpStatus::Declined)
        ->create(['venue_id' => $venue->id, 'event_id' => $event->id]);
    $invite->invitees()->where('user_id', $yes->id)->update(['responded_at' => now()]);

    return $venue;
}

it('counts what happened for a venue, leaving organizers out of the guests', function () {
    $venue = venueWithActivity('venue-plus');
    venueWithActivity('venue-plus');

    $statistics = new VenueStatistics($venue, 30);
    $event = $statistics->perEvent()->sole();
    $ages = collect($statistics->perAgeGroup())->keyBy('label');

    expect($statistics->totals())->toBe(['shown' => 4, 'plans' => 1, 'invited' => 2, 'accepted' => 1])
        ->and((new VenueStatistics($venue, 7))->totals()['shown'])->toBe(3)
        ->and([$event->impressions_count, $event->invites_count, $event->accepted_count])->toBe([4, 1, 1])
        ->and($statistics->perDay()[today()->toDateString()])->toBe(['shown' => 3, 'plans' => 1, 'accepted' => 1])
        ->and($statistics->perDay())->toHaveCount(30)
        ->and($ages['20 to 24']['shown'])->toBe(2)
        ->and($ages['30 to 39']['accepted'])->toBe(1)
        ->and($ages['Unknown']['shown'])->toBe(1);
});

it('shows as much as the plan includes', function (string $plan, array $sees, array $misses) {
    $venue = venueWithActivity($plan);

    Livewire::actingAs($venue->owner)->test('venue.statistics')->assertSee($sees)->assertDontSee($misses);
})->with([
    'standard' => ['venue-standard', ['Statistics come with'], ['Times suggested', 'Big quiz']],
    'simple' => ['venue-simple', ['Times suggested', 'Big quiz'], ['by age', 'Suggestion to plan']],
    'plus' => ['venue-plus', ['Times suggested', 'Big quiz', 'by age', 'Suggestion to plan'], ['Statistics come with']],
]);

it('is not for people', function () {
    Livewire::actingAs(User::factory()->create())->test('venue.statistics')->assertForbidden();
});

it('lets people store a birth year that stays private', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)->test('pages::settings.profile')->set('birthYear', '2003')->call('updateProfileInformation')->assertHasNoErrors();

    expect($user->fresh()->birth_year)->toBe(2003)
        ->and($user->fresh()->toArray())->not->toHaveKey('birth_year');

    Livewire::actingAs($user)->test('pages::settings.profile')->set('birthYear', '1700')->call('updateProfileInformation')->assertHasErrors('birthYear');
});
