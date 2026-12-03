<?php

use App\Actions\Availability\CalculateAvailabilityAction;
use App\Enums\Availability;
use App\Models\AvailabilityStatus;
use App\Models\Group;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Support\Carbon;
use Livewire\Livewire;

beforeEach(function () {
    $this->travelTo(Carbon::parse('2026-12-03 07:00'));

    $this->user = User::factory()->create();
});

function slot(string $key): TimeSlot
{
    return TimeSlot::where('key', $key)->sole();
}

function availabilityOf(User $user, string $date, string $slot): Availability
{
    $slots = TimeSlot::all();

    return app(CalculateAvailabilityAction::class)->execute(collect([$user]), $slots)[$user->id][$date][slot($slot)->id];
}

function busy(User $user, string $from, string $until): void
{
    $user->busyPeriods()->create(['starts_at' => $from, 'ends_at' => $until]);
}

it('derives a slot from how much of it is busy', function (string $from, string $until, Availability $expected) {
    busy($this->user, "2026-12-04 {$from}", "2026-12-04 {$until}");

    expect(availabilityOf($this->user, '2026-12-04', 'morning'))->toBe($expected);
})->with([
    'outside the slot' => ['12:00', '14:00', Availability::Free],
    'exactly half' => ['08:00', '10:00', Availability::Maybe],
    'more than half' => ['08:00', '10:15', Availability::Busy],
    'covering everything' => ['06:00', '13:00', Availability::Busy],
]);

it('does not count overlapping events twice', function () {
    busy($this->user, '2026-12-04 08:00', '2026-12-04 09:30');
    busy($this->user, '2026-12-04 08:00', '2026-12-04 09:30');

    expect(availabilityOf($this->user, '2026-12-04', 'morning'))->toBe(Availability::Maybe);
});

it('lets a manual override win over the calendar', function () {
    busy($this->user, '2026-12-04 08:00', '2026-12-04 12:00');

    $this->user->availabilityOverrides()->create([
        'date' => '2026-12-04',
        'time_slot_id' => slot('morning')->id,
        'availability_status_id' => AvailabilityStatus::forAvailability(Availability::Free)->id,
    ]);

    expect(availabilityOf($this->user, '2026-12-04', 'morning'))->toBe(Availability::Free);
});

it('cycles a slot through the manual states and back to automatic', function () {
    $morning = slot('morning');
    $component = Livewire::actingAs($this->user)->test('availability.grid');

    foreach ([Availability::Busy, Availability::Maybe, Availability::Free] as $expected) {
        $component->call('cycle', '2026-12-04', $morning->id);

        expect(availabilityOf($this->user, '2026-12-04', 'morning'))->toBe($expected)
            ->and($this->user->availabilityOverrides()->count())->toBe(1);
    }

    $component->call('cycle', '2026-12-04', $morning->id);

    expect($this->user->availabilityOverrides()->count())->toBe(0);
});

it('refuses to change slots outside the window or in the past', function (string $date) {
    $this->travelTo(Carbon::parse('2026-12-03 13:00'));

    Livewire::actingAs($this->user)
        ->test('availability.grid')
        ->call('cycle', $date, slot('morning')->id)
        ->assertStatus(422);
})->with(['2026-12-03', '2026-12-17']);

it('shows the availability page to people but not to venues', function () {
    $this->actingAs($this->user)->get(route('availability.index'))->assertOk()->assertSee('Link calendar');

    $this->actingAs(User::factory()->venue()->create())->get(route('availability.index'))->assertForbidden();
});

it('counts the free members of a group and names them', function () {
    $friend = User::factory()->create(['name' => 'Busy Bee']);
    $group = Group::create(['owner_id' => $this->user->id, 'name' => 'Kot']);
    $group->members()->attach($friend);
    busy($friend, '2026-12-04 08:00', '2026-12-04 12:00');

    Livewire::actingAs($this->user)
        ->test('availability.group-grid', ['group' => $group])
        ->assertSee('1/2 free')
        ->call('select', '2026-12-04', slot('morning')->id)
        ->assertSeeInOrder(['Busy', 'Busy Bee']);
});

it('hides the group grid from outsiders', function () {
    $group = Group::create(['owner_id' => $this->user->id, 'name' => 'Kot']);

    Livewire::actingAs(User::factory()->create())
        ->test('availability.group-grid', ['group' => $group])
        ->assertForbidden();
});
