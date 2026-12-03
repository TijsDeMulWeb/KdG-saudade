<?php

use App\Models\Follow;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->lisa = User::factory()->create(['name' => 'Lisa', 'username' => 'lisa']);
    $this->tom = User::factory()->create(['name' => 'Tom', 'username' => 'tom']);
});

it('asks for approval when following a private account', function () {
    $this->actingAs($this->lisa)->post(route('follows.store', $this->tom));
    $this->actingAs($this->lisa)->post(route('follows.store', $this->tom));

    expect(Follow::count())->toBe(1)
        ->and(Follow::sole()->isPending())->toBeTrue();
});

it('follows a public account immediately', function () {
    $elif = User::factory()->public()->create();

    $this->actingAs($this->lisa)->post(route('follows.store', $elif));

    expect(Follow::sole()->isPending())->toBeFalse()
        ->and($this->lisa->isFriendsWith($elif))->toBeFalse();
});

it('only makes friends of people who follow each other', function () {
    Follow::factory()->between($this->lisa, $this->tom)->accepted()->create();

    expect($this->lisa->isFriendsWith($this->tom))->toBeFalse();

    Follow::factory()->between($this->tom, $this->lisa)->accepted()->create();

    expect($this->lisa->isFriendsWith($this->tom))->toBeTrue()
        ->and(User::friendsOf($this->tom)->pluck('id')->all())->toBe([$this->lisa->id]);
});

it('does not allow following yourself or a venue', function () {
    $this->actingAs($this->lisa)->post(route('follows.store', $this->lisa))->assertForbidden();

    $venue = User::factory()->venue()->create();

    $this->actingAs($this->lisa)->post(route('follows.store', $venue))->assertForbidden();
});

it('lets only the followed person accept a request', function () {
    $follow = Follow::factory()->between($this->lisa, $this->tom)->create();

    $this->actingAs($this->lisa)->patch(route('followRequests.update', $follow))->assertForbidden();
    $this->actingAs($this->tom)->patch(route('followRequests.update', $follow))->assertRedirect();

    expect($follow->fresh()->isPending())->toBeFalse();
});

it('lets both sides end a follow', function (string $actor) {
    $follow = Follow::factory()->between($this->lisa, $this->tom)->accepted()->create();

    $this->actingAs($this->{$actor})->delete(route('follows.destroy', $follow))->assertRedirect();

    expect(Follow::count())->toBe(0);
})->with(['lisa', 'tom']);

it('keeps strangers away from a follow', function () {
    $follow = Follow::factory()->between($this->lisa, $this->tom)->create();

    $this->actingAs(User::factory()->create())
        ->delete(route('follows.destroy', $follow))
        ->assertForbidden();
});

it('groups people into requests, friends, following and followers', function () {
    $noah = User::factory()->create(['name' => 'Noah']);
    $elif = User::factory()->create(['name' => 'Elif']);
    $sara = User::factory()->create(['name' => 'Sara']);

    Follow::factory()->between($noah, $this->lisa)->create();
    Follow::factory()->between($this->lisa, $this->tom)->accepted()->create();
    Follow::factory()->between($this->tom, $this->lisa)->accepted()->create();
    Follow::factory()->between($this->lisa, $elif)->create();
    Follow::factory()->between($sara, $this->lisa)->accepted()->create();

    $this->actingAs($this->lisa)
        ->get(route('people.index'))
        ->assertOk()
        ->assertSeeInOrder(['Follow requests', 'Noah', 'Friends', 'Tom', 'You follow', 'Elif', 'Follows you', 'Sara'])
        ->assertViewHas('friends', fn ($friends) => $friends->pluck('name')->all() === ['Tom'])
        ->assertViewHas('following', fn ($following) => $following->pluck('name')->all() === ['Elif'])
        ->assertViewHas('followers', fn ($followers) => $followers->pluck('name')->all() === ['Sara']);
});

it('finds people by the start of their username', function () {
    User::factory()->create(['username' => 'bart']);

    $this->actingAs($this->lisa)
        ->get(route('people.search', ['search' => '@To']))
        ->assertOk()
        ->assertSee('@tom')
        ->assertDontSee('@bart');
});

it('rejects a search that is too short', function () {
    $this->actingAs($this->lisa)
        ->get(route('people.search', ['search' => 't']))
        ->assertSessionHasErrors('search');
});

it('shows a profile with a follow button and no counts', function () {
    $this->actingAs($this->tom)
        ->get(route('people.show', 'lisa'))
        ->assertOk()
        ->assertSee('This account is private.')
        ->assertSee(route('follows.store', $this->lisa))
        ->assertDontSee('followers');

    expect(Follow::count())->toBe(0);
});

it('brings a new account back to the invite link after registering', function () {
    $link = route('people.show', 'lisa');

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

it('approves waiting requests when an account becomes public', function () {
    $follow = Follow::factory()->between($this->tom, $this->lisa)->create();

    $this->actingAs($this->lisa);

    Livewire::test('pages::settings.profile')
        ->set('isPrivate', false)
        ->call('updateProfileInformation')
        ->assertHasNoErrors();

    expect($this->lisa->fresh()->is_private)->toBeFalse()
        ->and($follow->fresh()->isPending())->toBeFalse();
});
