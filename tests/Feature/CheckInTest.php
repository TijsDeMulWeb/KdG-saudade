<?php

use App\Actions\Invites\CreateInviteAction;
use App\Enums\RsvpStatus;
use App\Models\Category;
use App\Models\Invite;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->friend = User::factory()->create();
});

function runningMeetup(User $organizer, User $guest, RsvpStatus $status = RsvpStatus::Accepted): Invite
{
    return Invite::factory()->by($organizer)->inviting($guest, $status)->happeningNow()->create();
}

function checkInAs(User $user, Invite $invite)
{
    return Livewire::actingAs($user)->test('invites.rsvp', ['invite' => $invite])->call('checkIn');
}

it('checks in only while the meetup happens', function () {
    $later = Invite::factory()->by($this->user)->inviting($this->friend, RsvpStatus::Accepted)->create();

    checkInAs($this->friend, $later)->assertForbidden();

    $now = runningMeetup($this->user, $this->friend);
    checkInAs($this->friend, $now)->assertOk();

    expect($now->inviteeFor($this->friend)->checked_in_at)->not->toBeNull();

    checkInAs($this->friend, $now)->assertForbidden();

    $this->travel(5)->hours();
    checkInAs($this->user, $now)->assertForbidden();
});

it('refuses a check in without company or acceptance', function () {
    $alone = runningMeetup($this->user, $this->friend, RsvpStatus::Pending);

    checkInAs($this->user, $alone)->assertForbidden();
    checkInAs($this->friend, $alone)->assertForbidden();
});

it('awards the first plan badge to both once someone accepts', function () {
    $invite = app(CreateInviteAction::class)->execute($this->user, [
        'title' => 'Fries', 'location' => 'Square', 'starts_at' => now()->addDay(), 'ends_at' => now()->addDay()->addHour(),
    ], collect([$this->friend]));

    expect($this->user->badges)->toBeEmpty();

    Livewire::actingAs($this->friend)->test('invites.rsvp', ['invite' => $invite])->call('accept');

    expect($this->user->badges()->pluck('key')->all())->toBe(['first-plan'])
        ->and($this->friend->badges()->pluck('key')->all())->toBe(['first-plan']);
});

it('awards planner, always there and explorer at five', function () {
    $categories = Category::orderBy('id')->limit(5)->get();

    foreach ($categories as $index => $category) {
        $invite = runningMeetup($this->user, $this->friend);
        $invite->update(['category_id' => $category->id]);

        checkInAs($this->user, $invite);

        expect($this->user->badges()->count())->toBe($index === 4 ? 4 : 1);
    }

    expect($this->user->badges()->pluck('key')->sort()->values()->all())->toBe(['always-there', 'explorer', 'first-plan', 'planner']);
});

it('shows badges on a profile to followers only when private', function () {
    $invite = runningMeetup($this->user, $this->friend);
    checkInAs($this->user, $invite);

    $this->actingAs($this->user)->get(route('people.show', $this->user))->assertSee('First plan');
    $this->actingAs($this->friend)->get(route('people.show', $this->user))->assertDontSee('First plan');

    $this->user->update(['is_private' => false]);
    $this->actingAs($this->friend)->get(route('people.show', $this->user))->assertSee('First plan');
});
