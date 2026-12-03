<?php

use App\Models\Event;
use App\Models\User;
use App\Models\Venue;

it('shows people their own plans', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('plans.index'))
        ->assertOk()
        ->assertSee('Premium')
        ->assertSee('€4.95 a month')
        ->assertDontSee('Simple');
});

it('shows venues the venue plans', function () {
    $this->actingAs(Venue::factory()->create()->owner)
        ->get(route('plans.index'))
        ->assertOk()
        ->assertSee('€44.95 a month')
        ->assertSee('€89.95 a month')
        ->assertDontSee('Premium');
});

it('needs a venue profile before choosing a plan', function () {
    $this->actingAs(User::factory()->venue()->create())->get(route('plans.index'))->assertForbidden();
});

it('switches a person to premium and back', function () {
    $user = User::factory()->create();

    expect($user->can('hidePromotions', User::class))->toBeFalse();

    $this->actingAs($user)->put(route('subscriptions.update'), ['plan' => 'user-premium'])->assertRedirect(route('plans.index'));

    expect($user->refresh()->can('hidePromotions', User::class))->toBeTrue();

    $this->actingAs($user)->put(route('subscriptions.update'), ['plan' => 'user-standard']);

    expect($user->refresh()->can('hidePromotions', User::class))->toBeFalse();
});

it('unlocks group offers the moment a venue switches to plus', function () {
    $event = Event::factory()->create(['group_offer' => 'Free snacks']);
    $owner = $event->venue->owner;

    expect($owner->can('offerGroupDeals', $event->venue))->toBeFalse()
        ->and($event->visibleGroupOffer())->toBeNull();

    $this->actingAs($owner)->put(route('subscriptions.update'), ['plan' => 'venue-plus']);

    $event = Event::findOrFail($event->id);

    expect($owner->can('offerGroupDeals', $event->venue))->toBeTrue()
        ->and($event->visibleGroupOffer())->toBe('Free snacks');
});

it('refuses plans meant for someone else', function (string $plan) {
    $user = User::factory()->create();

    $this->actingAs($user)->put(route('subscriptions.update'), ['plan' => $plan])->assertForbidden();

    expect($user->refresh()->plan_id)->toBeNull();
})->with(['venue-plus', 'nonsense']);
