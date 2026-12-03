<?php

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use App\Models\Venue;
use App\Suggestions\Coordinates;
use Livewire\Livewire;

beforeEach(function () {
    $this->user = User::factory()->create();
});

it('opens for people but not for venue accounts', function () {
    $this->actingAs($this->user)->get(route('map.index'))->assertOk();
    $this->actingAs(User::factory()->venue()->create())->get(route('map.index'))->assertForbidden();
});

it('filters venues on category, including through their events', function () {
    $climbing = Venue::factory()->create(['name' => 'Wall']);
    $climbing->categories()->attach(Category::where('key', 'climbing')->sole());
    $quiz = Venue::factory()->create(['name' => 'Pub']);
    Event::factory()->for($quiz)->create(['title' => 'Big quiz']);

    Livewire::actingAs($this->user)->test('map.discover')
        ->assertSee(['Wall', 'Pub', 'Big quiz'])
        ->set('category', 'climbing')
        ->assertSee('Wall')
        ->assertDontSee('Pub')
        ->set('category', 'quiz')
        ->assertSee('Pub')
        ->assertDontSee('Wall')
        ->assertDispatched('venues-changed');
});

it('lists the nearest venue first', function () {
    $this->user->setHomeArea(new Coordinates(51.30, 4.40));
    Venue::factory()->create(['name' => 'Aaa far', 'latitude' => 51.20]);
    Venue::factory()->create(['name' => 'Zzz near', 'latitude' => 51.30]);

    Livewire::actingAs($this->user)->test('map.discover')->assertSeeInOrder(['Zzz near', 'Aaa far']);
});

it('lists featured venues above closer ones, except for premium viewers', function () {
    $this->user->setHomeArea(new Coordinates(51.30, 4.40));
    Venue::factory()->create(['name' => 'Aaa near', 'latitude' => 51.30]);
    Venue::factory()->onPlan('venue-plus')->create(['name' => 'Zzz paying', 'latitude' => 51.20]);

    // Names also appear in the map data, so look at the list itself.
    $listed = fn (User $viewer) => Livewire::actingAs($viewer)->test('map.discover')->instance()->venues->pluck('name')->all();

    expect($listed($this->user))->toBe(['Zzz paying', 'Aaa near']);

    $this->actingAs($this->user)->put(route('subscriptions.update'), ['plan' => 'user-premium']);

    expect($listed($this->user->fresh()))->toBe(['Aaa near', 'Zzz paying']);
});

it('features plus venues, except for premium viewers', function () {
    $plus = Venue::factory()->onPlan('venue-plus')->create();
    $simple = Venue::factory()->onPlan('venue-simple')->create();

    expect($plus->isFeaturedFor($this->user))->toBeTrue()
        ->and($simple->isFeaturedFor($this->user))->toBeFalse();

    $this->actingAs($this->user)->put(route('subscriptions.update'), ['plan' => 'user-premium']);

    expect($plus->isFeaturedFor($this->user->fresh()))->toBeFalse();
});
