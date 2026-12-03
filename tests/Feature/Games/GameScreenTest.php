<?php

use App\Enums\CardColour;
use App\Models\Game;
use App\Models\User;
use Livewire\Livewire;

function screen(Game $game, int $seat)
{
    return Livewire::actingAs(userAt($game, $seat))->test('games.table', ['game' => $game]);
}

it('shows only your own hand', function () {
    $game = startedGame(2);
    $game->cards()->discardStack()->update(['discarded' => false, 'position' => 900]);
    putOnTop($game, 'red-number-5');
    giveHand($game, 1, 'teal-number-7');
    giveHand($game, 2, 'blue-number-3');

    screen($game, 1)->assertSee('Teal 7')->assertDontSee('Blue 3');
});

it('asks for a colour before a wild card is played', function () {
    $game = startedGame(2);
    [$wild] = giveHand($game, 1, 'wild', 'teal-number-7');

    screen($game, 1)
        ->call('play', $wild->id)
        ->assertSet('wildCardId', $wild->id)
        ->call('chooseColour', 'teal');

    expect($game->refresh()->chosen_colour)->toBe(CardColour::Teal)->and($game->turn_seat)->toBe(2);
});

it('explains a refused move instead of failing', function () {
    $game = startedGame(2);

    screen($game, 2)->call('draw')->assertOk()->assertSee('It is not your turn.');
});

it('tells the players when the table is gone', function () {
    $game = startedGame(2);
    $screen = screen($game, 2);
    $game->delete();

    $screen->call('draw')->assertOk()->assertSee('The table is closed.');
});

it('is closed to people who are not playing', function () {
    $game = startedGame(2);

    Livewire::actingAs(User::factory()->create())->test('games.table', ['game' => $game])->assertForbidden();
});

it('announces the winner', function () {
    $game = startedGame(2);
    $game->cards()->discardStack()->update(['discarded' => false, 'position' => 900]);
    putOnTop($game, 'red-number-5');
    [$card] = giveHand($game, 1, 'red-number-1');

    screen($game, 1)->call('play', $card->id)->assertSee('You win!');
});
