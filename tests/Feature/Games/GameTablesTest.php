<?php

use App\Models\Game;
use App\Models\Group;
use App\Models\User;

beforeEach(function () {
    $this->host = User::factory()->create();
    $this->friend = User::factory()->create();
    $this->group = Group::factory()->create(['owner_id' => $this->host->id]);
    $this->group->syncFriends([$this->friend->id]);
});

function position(float $latitude = 51.2205, float $accuracy = 20): array
{
    return ['latitude' => $latitude, 'longitude' => 4.4024, 'accuracy' => $accuracy];
}

function openTable(): Game
{
    return Game::factory()->create(['group_id' => test()->group->id, 'host_id' => test()->host->id]);
}

it('opens a table for a group and shows it there', function () {
    $this->actingAs($this->host)->post(route('games.store', $this->group), position())
        ->assertRedirect(route('games.show', Game::sole()));

    $this->actingAs($this->friend)->get(route('groups.show', $this->group))
        ->assertSee(route('games.join', Game::sole()));
});

it('allows one open table per group', function () {
    openTable();

    $this->actingAs($this->friend)->post(route('games.store', $this->group), position())
        ->assertSessionHasErrors('location');

    expect(Game::count())->toBe(1);
});

it('lets a group member within reach join', function (float $latitude) {
    $game = openTable();

    $this->actingAs($this->friend)->post(route('games.join', $game), position($latitude))
        ->assertRedirect(route('games.show', $game));

    expect($game->players()->count())->toBe(2);
})->with([51.2205, 51.2231]);

it('refuses a position that is too far, too rough or missing', function (array $input, string $field) {
    $game = openTable();

    $this->actingAs($this->friend)->post(route('games.join', $game), $input)->assertSessionHasErrors($field);

    expect($game->players()->count())->toBe(1);
})->with([
    'about 330 m away' => [fn () => position(51.2235), 'location'],
    'too rough' => [fn () => position(accuracy: 301), 'location'],
    'missing' => [[], 'latitude'],
]);

it('keeps strangers out, however close they are', function () {
    $game = openTable();
    $stranger = User::factory()->create();

    $this->actingAs($stranger)->post(route('games.join', $game), position())->assertForbidden();
    $this->actingAs($stranger)->post(route('games.store', $this->group), position())->assertForbidden();
    $this->actingAs($stranger)->get(route('games.show', $game))->assertForbidden();
});

it('has room for six', function () {
    $game = openTable();

    foreach (User::factory()->count(5)->create() as $user) {
        $game->seat($user);
    }

    $this->actingAs($this->friend)->post(route('games.join', $game), position())->assertForbidden();
});

it('lets only the host deal and close', function () {
    $game = openTable();
    $game->seat($this->friend);

    $this->actingAs($this->friend)->post(route('games.start', $game))->assertForbidden();
    $this->actingAs($this->friend)->delete(route('games.destroy', $game))->assertForbidden();
    $this->actingAs($this->host)->post(route('games.start', $game))->assertRedirect();

    expect($game->refresh()->isPlaying())->toBeTrue();

    $this->actingAs($this->host)->delete(route('games.destroy', $game))->assertRedirect(route('groups.show', $this->group));

    expect(Game::count())->toBe(0);
});

it('does not deal to a table of one', function () {
    $this->actingAs($this->host)->post(route('games.start', openTable()))->assertSessionHasErrors('game');
});

it('closes the door for whoever leaves the group', function () {
    $game = openTable();
    $game->seat($this->friend);
    $this->group->members()->detach($this->friend);

    $this->actingAs($this->friend)->get(route('games.show', $game))->assertForbidden();
});
