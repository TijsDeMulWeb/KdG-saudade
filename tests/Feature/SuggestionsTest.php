<?php

use App\Actions\Suggestions\SuggestPlansAction;
use App\Models\Category;
use App\Models\Event;
use App\Models\Group;
use App\Models\SuggestionImpression;
use App\Models\User;
use App\Models\Venue;
use App\Suggestions\Coordinates;
use Illuminate\Support\Carbon;

beforeEach(function () {
    $this->travelTo(Carbon::parse('2026-12-03 07:00'));

    $this->user = User::factory()->create();
    $this->friend = User::factory()->create();
    $this->group = Group::create(['owner_id' => $this->user->id, 'name' => 'Kot']);
    $this->group->members()->attach($this->friend);
});

function quizEvent(array $attributes = [], string $plan = 'venue-standard'): Event
{
    return Event::factory()
        ->for(Venue::factory()->onPlan($plan))
        ->create(['starts_at' => '2026-12-05 20:00', 'ends_at' => '2026-12-05 23:00', ...$attributes]);
}

function suggestionsFor(Group $group, User $user)
{
    return app(SuggestPlansAction::class)->execute($group, $user->fresh());
}

function markBusy(User $user, string $from, string $until): void
{
    $user->busyPeriods()->create(['starts_at' => $from, 'ends_at' => $until]);
}

it('suggests an event when at least two members are free, the requester included', function () {
    quizEvent();

    expect(suggestionsFor($this->group, $this->user))->toHaveCount(1);

    markBusy($this->friend, '2026-12-05 18:00', '2026-12-06 00:00');

    expect(suggestionsFor($this->group, $this->user))->toBeEmpty();
});

it('leaves out plans the requester cannot make', function () {
    $this->group->members()->attach(User::factory()->create());
    quizEvent();
    markBusy($this->user, '2026-12-05 18:00', '2026-12-06 00:00');

    expect(suggestionsFor($this->group, $this->user))->toBeEmpty();
});

it('needs members to be free for the whole event', function () {
    quizEvent(['starts_at' => '2026-12-05 11:00', 'ends_at' => '2026-12-05 14:00']);
    markBusy($this->friend, '2026-12-05 12:00', '2026-12-05 18:00');

    expect(suggestionsFor($this->group, $this->user))->toBeEmpty();
});

it('ranks closer venues higher', function () {
    $this->user->setHomeArea(new Coordinates(51.22, 4.40));
    $near = quizEvent();
    $far = quizEvent();
    $far->venue->update(['latitude' => 51.30, 'longitude' => 4.40]);

    expect(suggestionsFor($this->group, $this->user)->pluck('event.id')->all())->toBe([$near->id, $far->id]);
});

it('never suggests what the group dislikes, even when paid for', function () {
    $event = quizEvent(plan: 'venue-plus');

    Category::where('key', 'quiz')->sole()->ideaCards->each(
        fn ($card) => $this->user->swipes()->create(['idea_card_id' => $card->id, 'liked' => false]),
    );
    Category::where('key', 'quiz')->sole()->ideaCards->each(
        fn ($card) => $this->friend->swipes()->create(['idea_card_id' => $card->id, 'liked' => false]),
    );

    expect(suggestionsFor($this->group, $this->user)->pluck('event.id'))->not->toContain($event->id);
});

it('boosts and labels paying venues, except for premium users', function () {
    $standard = quizEvent(['starts_at' => '2026-12-04 20:00', 'ends_at' => '2026-12-04 23:00']);
    $simple = quizEvent(plan: 'venue-simple');
    $plus = quizEvent(['starts_at' => '2026-12-06 20:00', 'ends_at' => '2026-12-06 23:00'], 'venue-plus');

    $suggestions = suggestionsFor($this->group, $this->user);

    expect($suggestions->pluck('event.id')->all())->toBe([$plus->id, $simple->id, $standard->id])
        ->and($suggestions->pluck('promoted')->all())->toBe([true, true, false]);

    $this->actingAs($this->user)->put(route('subscriptions.update'), ['plan' => 'user-premium']);

    $suggestions = suggestionsFor($this->group, $this->user);

    expect($suggestions->pluck('event.id')->all())->toBe([$standard->id, $simple->id, $plus->id])
        ->and($suggestions->pluck('promoted')->unique()->all())->toBe([false]);
});

it('offers a visit to a venue the group likes when it has no event', function () {
    $venue = Venue::factory()->create();
    $venue->categories()->attach(Category::where('key', 'quiz')->sole());

    expect(suggestionsFor($this->group, $this->user))->toBeEmpty();

    $this->user->swipes()->create(['idea_card_id' => Category::where('key', 'quiz')->sole()->ideaCards()->first()->id, 'liked' => true]);

    $suggestion = suggestionsFor($this->group, $this->user)->sole();

    expect($suggestion->event)->toBeNull()
        ->and($suggestion->slot->key)->toBe('afternoon')
        ->and($suggestion->reasons())->toContain('2 of 2 are free', 'the group likes quiz');
});

it('shows at most three suggestions, one per venue', function () {
    foreach (range(1, 4) as $ignored) {
        $event = quizEvent();
        Event::factory()->for($event->venue)->create(['starts_at' => '2026-12-07 20:00', 'ends_at' => '2026-12-07 23:00']);
    }

    expect(suggestionsFor($this->group, $this->user)->pluck('venue.id')->unique())->toHaveCount(3);
});

it('shows suggestions on the group page and counts each once a day', function () {
    quizEvent(['title' => 'Big quiz']);

    $this->actingAs($this->user)->get(route('groups.show', $this->group))->assertOk()->assertSee('Big quiz')->assertSee('2 of 2 are free');
    $this->actingAs($this->user)->get(route('groups.show', $this->group));

    expect(SuggestionImpression::count())->toBe(1);

    $this->travel(1)->days();
    $this->actingAs($this->user)->get(route('groups.show', $this->group));

    expect(SuggestionImpression::count())->toBe(2);
});

it('stores a home area only roughly', function () {
    $this->actingAs($this->user)->get(route('homeArea.edit'))->assertOk();
    $this->actingAs($this->user)->put(route('homeArea.update'), ['latitude' => '51.219448', 'longitude' => '4.402464'])->assertRedirect();

    expect($this->user->refresh()->home_latitude)->toBe(51.22)
        ->and($this->user->home_longitude)->toBe(4.4)
        ->and($this->user->toArray())->not->toHaveKey('home_latitude');

    $this->actingAs($this->user)->delete(route('homeArea.destroy'));

    expect($this->user->refresh()->homeArea())->toBeNull();
});
