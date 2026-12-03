<?php

use App\Models\Friendship;
use App\Models\User;

beforeEach(function () {
    $this->lisa = User::factory()->create(['name' => 'Lisa', 'username' => 'lisa']);
    $this->tom = User::factory()->create(['name' => 'Tom', 'username' => 'tom']);
});

it('finds people by the start of their username', function () {
    User::factory()->create(['username' => 'bart']);

    $this->actingAs($this->lisa)
        ->get(route('friendRequests.create', ['search' => '@To']))
        ->assertOk()
        ->assertSee('@tom')
        ->assertDontSee('@bart');
});

it('rejects a search that is too short', function () {
    $this->actingAs($this->lisa)
        ->get(route('friendRequests.create', ['search' => 't']))
        ->assertSessionHasErrors('search');
});

it('sends a friend request once', function () {
    $this->actingAs($this->lisa)->post(route('friendRequests.store', $this->tom));
    $this->actingAs($this->lisa)->post(route('friendRequests.store', $this->tom));

    expect(Friendship::count())->toBe(1)
        ->and($this->lisa->isFriendsWith($this->tom))->toBeFalse();
});

it('makes friends when both ask each other', function () {
    $this->actingAs($this->lisa)->post(route('friendRequests.store', $this->tom));
    $this->actingAs($this->tom)->post(route('friendRequests.store', $this->lisa));

    expect(Friendship::count())->toBe(1)
        ->and($this->lisa->isFriendsWith($this->tom))->toBeTrue();
});

it('does not allow befriending yourself or a venue', function () {
    $this->actingAs($this->lisa)->post(route('friendRequests.store', $this->lisa))->assertForbidden();

    $venue = User::factory()->venue()->create();

    $this->actingAs($this->lisa)->post(route('friendRequests.store', $venue))->assertForbidden();
});

it('lets only the addressee accept a request', function () {
    $friendship = Friendship::factory()->create(['requester_id' => $this->lisa->id, 'addressee_id' => $this->tom->id]);

    $this->actingAs($this->lisa)->patch(route('friendRequests.update', $friendship))->assertForbidden();
    $this->actingAs($this->tom)->patch(route('friendRequests.update', $friendship))->assertRedirect();

    expect($this->tom->isFriendsWith($this->lisa))->toBeTrue()
        ->and(User::friendsOf($this->lisa)->pluck('id')->all())->toBe([$this->tom->id])
        ->and(User::friendsOf($this->tom)->pluck('id')->all())->toBe([$this->lisa->id]);
});

it('lets the addressee decline and the requester cancel', function (string $actor) {
    $friendship = Friendship::factory()->create(['requester_id' => $this->lisa->id, 'addressee_id' => $this->tom->id]);

    $this->actingAs($this->{$actor})->delete(route('friendRequests.destroy', $friendship))->assertRedirect();

    expect(Friendship::count())->toBe(0);
})->with(['lisa', 'tom']);

it('keeps strangers away from a request', function () {
    $friendship = Friendship::factory()->create(['requester_id' => $this->lisa->id, 'addressee_id' => $this->tom->id]);

    $this->actingAs(User::factory()->create())
        ->delete(route('friendRequests.destroy', $friendship))
        ->assertForbidden();
});

it('lists friends and requests', function () {
    $noah = User::factory()->create(['name' => 'Noah']);
    Friendship::factory()->accepted()->create(['requester_id' => $this->tom->id, 'addressee_id' => $this->lisa->id]);
    Friendship::factory()->create(['requester_id' => $noah->id, 'addressee_id' => $this->lisa->id]);

    $this->actingAs($this->lisa)
        ->get(route('friends.index'))
        ->assertOk()
        ->assertSeeInOrder(['Requests for you', 'Noah', 'Your friends', 'Tom']);
});

it('removes a friend', function () {
    Friendship::factory()->accepted()->create(['requester_id' => $this->tom->id, 'addressee_id' => $this->lisa->id]);

    $this->actingAs($this->lisa)->delete(route('friends.destroy', $this->tom))->assertRedirect(route('friends.index'));

    expect(Friendship::count())->toBe(0);
});

it('connects friends through an invite link', function () {
    $this->actingAs($this->tom)
        ->get(route('friendLinks.show', $this->lisa->friend_code))
        ->assertOk()
        ->assertSee('Lisa invited you');

    $this->actingAs($this->tom)
        ->post(route('friendLinks.store', $this->lisa->friend_code))
        ->assertRedirect(route('friends.index'));

    expect($this->lisa->isFriendsWith($this->tom))->toBeTrue();
});

it('brings a new account back to the invite link after registering', function () {
    $link = route('friendLinks.show', $this->lisa->friend_code);

    $this->get($link)->assertRedirect(route('login'));

    $this->post(route('register.store'), [
        'account_type' => 'user',
        'name' => 'Amira',
        'username' => 'amira',
        'email' => 'amira@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertRedirect($link);
});
