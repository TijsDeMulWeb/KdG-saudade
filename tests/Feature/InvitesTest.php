<?php

use App\Enums\RsvpStatus;
use App\Models\Event;
use App\Models\Group;
use App\Models\Invite;
use App\Models\User;
use App\Notifications\InviteAnswered;
use App\Notifications\InviteCancelled;
use App\Notifications\InviteReceived;
use Illuminate\Notifications\ChannelManager;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

beforeEach(function () {
    $this->travelTo(Carbon::parse('2026-12-03 07:00'));
    $this->user = User::factory()->create();
    $this->friend = User::factory()->create();
    $this->group = Group::create(['owner_id' => $this->user->id, 'name' => 'Kot']);
    $this->group->members()->attach($this->friend);
});

function suggestionKey(Event $event): string
{
    return "{$event->venue_id}:{$event->id}:2026-12-05:evening";
}

function planPayload(User $guest, array $overrides = []): array
{
    return [
        'title' => 'Fries', 'location' => 'The square',
        'starts_at' => '2026-12-04T19:00', 'ends_at' => '2026-12-04T21:00',
        'guests' => [$guest->id], ...$overrides,
    ];
}

it('invites the free members to a suggestion with one tap', function () {
    Notification::fake();

    $busy = User::factory()->create();
    $this->group->members()->attach($busy);
    $busy->busyPeriods()->create(['starts_at' => '2026-12-05 18:00', 'ends_at' => '2026-12-06 00:00']);
    $event = Event::factory()->create(['starts_at' => '2026-12-05 20:00', 'ends_at' => '2026-12-05 23:00']);

    $this->actingAs($this->user)
        ->post(route('suggestionInvites.store', $this->group), ['key' => suggestionKey($event)])
        ->assertRedirect(route('invites.show', Invite::sole()));

    $invite = Invite::sole();

    expect($invite->event_id)->toBe($event->id)
        ->and($invite->suggested)->toBeTrue()
        ->and($invite->invitees()->pluck('user_id')->sort()->values()->all())->toBe([$this->user->id, $this->friend->id])
        ->and($invite->inviteeFor($this->user)->rsvp())->toBe(RsvpStatus::Accepted)
        ->and($invite->inviteeFor($this->friend)->rsvp())->toBe(RsvpStatus::Pending);

    Notification::assertSentTo($this->friend, InviteReceived::class);
    Notification::assertNotSentTo([$this->user, $busy], InviteReceived::class);

    $this->actingAs($this->user)->post(route('suggestionInvites.store', $this->group), ['key' => suggestionKey($event)]);

    expect(Invite::count())->toBe(1);
});

it('refuses a suggestion that is not on offer', function () {
    $this->actingAs($this->user)
        ->post(route('suggestionInvites.store', $this->group), ['key' => '999:0:2026-12-05:evening'])
        ->assertRedirect(route('groups.show', $this->group));

    expect(Invite::count())->toBe(0);
});

it('creates an own plan for group members only', function () {
    $this->actingAs($this->user)->get(route('invites.create', $this->group))->assertOk();

    $this->actingAs($this->user)
        ->post(route('invites.store', $this->group), planPayload(User::factory()->create()))
        ->assertSessionHasErrors('guests.0');

    $this->actingAs($this->user)
        ->post(route('invites.store', $this->group), planPayload($this->friend, ['location' => '']))
        ->assertSessionHasErrors('location');

    $this->actingAs($this->user)->post(route('invites.store', $this->group), planPayload($this->friend))->assertSessionHasNoErrors();

    expect(Invite::sole()->location)->toBe('The square');

    $stranger = User::factory()->create();
    $this->actingAs($stranger)->get(route('invites.create', $this->group))->assertForbidden();
    $this->actingAs($stranger)->post(route('invites.store', $this->group), planPayload($this->friend))->assertForbidden();
    $this->actingAs($stranger)->get(route('invites.show', Invite::sole()))->assertForbidden();
});

it('lets guests accept and decline', function () {
    Notification::fake();

    $invite = Invite::factory()->by($this->user)->inviting($this->friend)->create();

    Livewire::actingAs($this->friend)->test('invites.rsvp', ['invite' => $invite])
        ->call('accept')
        ->assertSee('2 coming')
        ->call('decline')
        ->assertSee('1 coming');

    expect($invite->inviteeFor($this->friend)->rsvp())->toBe(RsvpStatus::Declined);
    Notification::assertSentTo($this->user, InviteAnswered::class);

    Livewire::actingAs($this->user)->test('invites.rsvp', ['invite' => $invite])->call('decline')->assertForbidden();

    $this->travel(3)->days();
    Livewire::actingAs($this->friend)->test('invites.rsvp', ['invite' => $invite])->call('accept')->assertForbidden();
});

it('lets only the organizer cancel, and only before it starts', function () {
    Notification::fake();

    $invite = Invite::factory()->by($this->user)->inviting($this->friend)->create();

    $this->actingAs($this->friend)->delete(route('invites.destroy', $invite))->assertForbidden();
    $this->actingAs($this->user)->delete(route('invites.destroy', $invite))->assertRedirect(route('invites.index'));

    Notification::assertSentTo($this->friend, InviteCancelled::class);

    $running = Invite::factory()->by($this->user)->happeningNow()->create();
    $this->actingAs($this->user)->delete(route('invites.destroy', $running))->assertForbidden();
});

it('shows plans on the home page, group page and overview', function () {
    $invite = Invite::factory()->by($this->user)->inviting($this->friend)->create(['title' => 'Fries night', 'group_id' => $this->group->id]);

    foreach ([route('app.index'), route('groups.show', $this->group), route('invites.index'), route('invites.show', $invite)] as $url) {
        $this->actingAs($this->friend)->get($url)->assertOk()->assertSee('Fries night');
    }
});

it('shows notifications and marks them read', function () {
    Notification::swap(app(ChannelManager::class));

    $this->actingAs($this->user)->post(route('invites.store', $this->group), planPayload($this->friend));

    expect($this->friend->unreadNotifications()->count())->toBe(1);

    $this->actingAs($this->friend)->get(route('notifications.index'))->assertOk()->assertSee('invites you: Fries');

    expect($this->friend->unreadNotifications()->count())->toBe(0);
});
