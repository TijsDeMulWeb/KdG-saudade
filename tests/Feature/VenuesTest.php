<?php

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->travelTo(Carbon::parse('2026-12-03 12:00'));
});

function venueInput(array $overrides = []): array
{
    return [
        'name' => 'De Kelder',
        'description' => 'Cosy.',
        'address' => 'Grote Markt 1, Antwerpen',
        'latitude' => '51.2213',
        'longitude' => '4.3997',
        'categories' => [Category::where('key', 'quiz')->sole()->id],
        ...$overrides,
    ];
}

function eventInput(array $overrides = []): array
{
    return [
        'title' => 'Quiz',
        'category_id' => Category::where('key', 'quiz')->sole()->id,
        'starts_at' => '2026-12-05T20:00',
        'ends_at' => '2026-12-05T23:00',
        'price' => '4.50',
        'capacity' => 40,
        ...$overrides,
    ];
}

it('asks a new venue account to set up its profile', function () {
    $this->actingAs(User::factory()->venue()->create())
        ->get(route('venueDashboard.index'))
        ->assertRedirect(route('venues.create'));
});

it('creates a venue on the standard plan', function () {
    $owner = User::factory()->venue()->create();

    $this->actingAs($owner)->get(route('venues.create'))->assertOk();
    $this->actingAs($owner)->post(route('venues.store'), venueInput())->assertRedirect(route('venues.edit'));

    $venue = $owner->venue()->sole();

    expect($venue->plan->key)->toBe('venue-standard')
        ->and($venue->categories()->count())->toBe(1);

    $this->actingAs($owner)->post(route('venues.store'), venueInput())->assertForbidden();
    $this->actingAs($owner->fresh())->get(route('venues.edit'))->assertOk();
    $this->actingAs($owner->fresh())->get(route('venueDashboard.index'))->assertOk()->assertSee('De Kelder');
});

it('needs a location and a category', function () {
    $this->actingAs(User::factory()->venue()->create())
        ->post(route('venues.store'), venueInput(['latitude' => '', 'categories' => []]))
        ->assertSessionHasErrors(['latitude', 'categories']);
});

it('keeps people away from venue management', function () {
    $person = User::factory()->create();

    $this->actingAs($person)->get(route('venues.create'))->assertForbidden();
    $this->actingAs($person)->post(route('venues.store'), venueInput())->assertForbidden();
    $this->actingAs($person)->get(route('events.index'))->assertForbidden();
});

it('shows a venue with its upcoming events to people', function () {
    $venue = Venue::factory()->create();
    Event::factory()->for($venue)->create(['title' => 'Tomorrow quiz']);
    Event::factory()->for($venue)->create(['title' => 'Old quiz', 'starts_at' => '2026-11-01 20:00', 'ends_at' => '2026-11-01 23:00']);

    $this->actingAs(User::factory()->create())
        ->get(route('venues.show', $venue))
        ->assertOk()
        ->assertSee('Tomorrow quiz')
        ->assertDontSee('Old quiz');
});

it('publishes an event with a price in cents', function () {
    $venue = Venue::factory()->create();

    $this->actingAs($venue->owner)->get(route('events.create'))->assertOk();
    $this->actingAs($venue->owner)->post(route('events.store'), eventInput())->assertRedirect(route('events.index'));

    expect($venue->events()->sole()->price_in_cents)->toBe(450);

    $this->actingAs($venue->owner)->get(route('events.index'))->assertOk()->assertSee('€4.50');
});

it('rejects events in the past or ending before they start', function (array $input, string $field) {
    $venue = Venue::factory()->create();

    $this->actingAs($venue->owner)->post(route('events.store'), eventInput($input))->assertSessionHasErrors($field);
})->with([
    [['starts_at' => '2026-12-01T20:00'], 'starts_at'],
    [['ends_at' => '2026-12-05T19:00'], 'ends_at'],
]);

it('only allows group offers on the plus plan', function () {
    $standard = Venue::factory()->create();
    $plus = Venue::factory()->onPlan('venue-plus')->create();

    $this->actingAs($standard->owner)
        ->post(route('events.store'), eventInput(['group_offer' => 'Free snacks']))
        ->assertSessionHasErrors('group_offer');

    $this->actingAs($plus->owner)
        ->post(route('events.store'), eventInput(['group_offer' => 'Free snacks']))
        ->assertSessionHasNoErrors();

    expect($plus->events()->sole()->visibleGroupOffer())->toBe('Free snacks');
});

it('hides a saved group offer after leaving the plus plan', function () {
    $event = Event::factory()->for(Venue::factory())->create(['group_offer' => 'Free snacks']);

    expect($event->visibleGroupOffer())->toBeNull();
});

it('protects the events of other venues', function () {
    $event = Event::factory()->create();
    $intruder = Venue::factory()->create()->owner;

    $this->actingAs($intruder)->get(route('events.edit', $event))->assertForbidden();
    $this->actingAs($intruder)->put(route('events.update', $event), eventInput())->assertForbidden();
    $this->actingAs($intruder)->delete(route('events.destroy', $event))->assertForbidden();
});

it('updates and deletes its own event', function () {
    $event = Event::factory()->create();

    $this->actingAs($event->venue->owner)->get(route('events.edit', $event))->assertOk();
    $this->actingAs($event->venue->owner)->put(route('events.update', $event), eventInput(['title' => 'New title']))->assertSessionHasNoErrors();

    expect($event->refresh()->title)->toBe('New title');

    $this->actingAs($event->venue->owner)->delete(route('events.destroy', $event));

    expect(Event::count())->toBe(0);
});

it('stores a resized photo and removes the file with the account', function () {
    Storage::fake('public');
    $venue = Venue::factory()->create();

    $this->actingAs($venue->owner)
        ->post(route('venuePhotos.store'), ['photo' => UploadedFile::fake()->image('front.png', 3000, 1500)])
        ->assertSessionHasNoErrors();

    $path = $venue->photos()->sole()->path;

    expect(getimagesizefromstring(Storage::disk('public')->get($path))[0])->toBe(1600);

    $venue->owner->delete();

    Storage::disk('public')->assertMissing($path);
});

it('protects the photos of other venues', function () {
    $photo = Venue::factory()->create()->photos()->create(['path' => 'venues/x.jpg']);

    $this->actingAs(Venue::factory()->create()->owner)
        ->delete(route('venuePhotos.destroy', $photo))
        ->assertForbidden();
});
