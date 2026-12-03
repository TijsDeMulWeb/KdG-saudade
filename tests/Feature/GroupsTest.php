<?php

use App\Models\Follow;
use App\Models\Group;
use App\Models\User;

function befriend(User $first, User $second): void
{
    Follow::factory()->between($first, $second)->accepted()->create();
    Follow::factory()->between($second, $first)->accepted()->create();
}

beforeEach(function () {
    $this->lisa = User::factory()->create();
    $this->tom = User::factory()->create();

    befriend($this->lisa, $this->tom);

    $this->actingAs($this->lisa);
});

it('creates a group with the owner as a member', function () {
    $this->post(route('groups.store'), ['name' => 'Kot', 'members' => [$this->tom->id]])
        ->assertRedirect(route('groups.show', Group::sole()));

    expect(Group::sole()->members()->pluck('users.id')->sort()->values()->all())
        ->toBe(collect([$this->lisa->id, $this->tom->id])->sort()->values()->all());
});

it('only accepts friends as members', function () {
    $follower = User::factory()->create();
    Follow::factory()->between($follower, $this->lisa)->accepted()->create();

    $this->post(route('groups.store'), ['name' => 'Kot', 'members' => [$follower->id]])
        ->assertSessionHasErrors('members.0');
});

it('needs two to twelve people', function (int $friendCount) {
    $friends = User::factory($friendCount)->create();
    $friends->each(fn (User $friend) => befriend($this->lisa, $friend));

    $this->post(route('groups.store'), ['name' => 'Kot', 'members' => $friends->pluck('id')->all()])
        ->assertSessionHasErrors('members');
})->with([0, 12]);

it('shows a group to members only', function () {
    $group = Group::factory()->create(['owner_id' => $this->lisa->id]);

    $this->get(route('groups.show', $group))->assertOk();

    $this->actingAs(User::factory()->create())->get(route('groups.show', $group))->assertForbidden();
});

it('lets only the owner edit and delete', function () {
    $group = Group::factory()->create(['owner_id' => $this->lisa->id]);
    $group->syncFriends([$this->tom->id]);

    $this->actingAs($this->tom)->put(route('groups.update', $group), ['name' => 'Mine', 'members' => [$this->lisa->id]])->assertForbidden();
    $this->actingAs($this->tom)->delete(route('groups.destroy', $group))->assertForbidden();

    $this->actingAs($this->lisa)->put(route('groups.update', $group), ['name' => 'Renamed', 'members' => [$this->tom->id]]);

    expect($group->fresh()->name)->toBe('Renamed');

    $this->delete(route('groups.destroy', $group))->assertRedirect(route('groups.index'));

    expect(Group::count())->toBe(0);
});

it('lets a member leave but not the owner', function () {
    $group = Group::factory()->create(['owner_id' => $this->lisa->id]);
    $group->syncFriends([$this->tom->id]);

    $this->delete(route('groupMemberships.destroy', $group))->assertForbidden();
    $this->actingAs($this->tom)->delete(route('groupMemberships.destroy', $group))->assertRedirect(route('groups.index'));

    expect($group->hasMember($this->tom))->toBeFalse();
});

it('removes someone from your groups when you stop being friends', function (string $follower) {
    $group = Group::factory()->create(['owner_id' => $this->lisa->id]);
    $group->syncFriends([$this->tom->id]);

    $follower = $this->{$follower};

    $this->actingAs($follower)->delete(route('follows.destroy', $follower->sentFollows()->sole()));

    expect($group->hasMember($this->tom))->toBeFalse()
        ->and($group->hasMember($this->lisa))->toBeTrue();
})->with(['lisa', 'tom']);
