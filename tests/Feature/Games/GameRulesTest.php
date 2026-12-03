<?php

use App\Actions\Games\CallLastAction;
use App\Actions\Games\CallOutAction;
use App\Actions\Games\DrawCardAction;
use App\Actions\Games\PlayCardAction;
use App\Actions\Games\StartGameAction;
use App\Enums\CardColour;
use App\Enums\CardKind;
use App\Games\GameRuleViolation;
use App\Models\Game;

function play(Game $game, int $seat, int $cardId, ?CardColour $colour = null): void
{
    app(PlayCardAction::class)->execute($game, userAt($game, $seat), $cardId, $colour);
    $game->refresh();
}

it('deals seven cards each and opens with a number', function () {
    $game = startedGame(3);

    expect([handSize($game, 1), handSize($game, 2), handSize($game, 3)])->toBe([7, 7, 7])
        ->and($game->topCard()->type->kind)->toBe(CardKind::Number)
        ->and($game->cards()->pile()->count())->toBe(112 - 21 - 1)
        ->and($game->turn_seat)->toBe(1)
        ->and($game->latitude)->toBeNull()
        ->and($game->longitude)->toBeNull();
});

it('needs two players and starts only once', function () {
    expect(fn () => app(StartGameAction::class)->execute(Game::factory()->create()))->toThrow(GameRuleViolation::class);

    $game = startedGame(2);

    expect(fn () => app(StartGameAction::class)->execute($game))->toThrow(GameRuleViolation::class)
        ->and($game->cards()->count())->toBe(112);
});

it('takes a card that matches colour or number and passes the turn', function (string $key) {
    $game = startedGame();
    putOnTop($game, 'red-number-5');
    [$card] = giveHand($game, 1, $key, 'blue-number-1', 'blue-number-2');

    play($game, 1, $card->id);

    expect($game->topCard()->id)->toBe($card->id)
        ->and($game->turn_seat)->toBe(2)
        ->and(handSize($game, 1))->toBe(2);
})->with(['red-number-9', 'teal-number-5']);

it('refuses moves that are not allowed and changes nothing', function () {
    $game = startedGame();
    putOnTop($game, 'red-number-5');
    [$wrong, $fits] = giveHand($game, 1, 'blue-number-1', 'red-number-2');
    [$theirs] = giveHand($game, 2, 'red-number-3');

    expect(fn () => play($game, 1, $wrong->id))->toThrow(GameRuleViolation::class)
        ->and(fn () => play($game, 1, $theirs->id))->toThrow(GameRuleViolation::class)
        ->and(fn () => play($game, 2, $theirs->id))->toThrow(GameRuleViolation::class);

    play($game, 1, $fits->id);

    expect(fn () => play($game, 1, $fits->id))->toThrow(GameRuleViolation::class)
        ->and($game->turn_seat)->toBe(2);
});

it('applies the special cards', function (string $key, int $turn, array $hands) {
    $game = startedGame();
    putOnTop($game, 'red-number-5');
    [$card] = giveHand($game, 1, $key, 'blue-number-1', 'blue-number-2');

    play($game, 1, $card->id, CardColour::Teal);

    expect($game->turn_seat)->toBe($turn)
        ->and([handSize($game, 2), handSize($game, 3)])->toBe($hands);
})->with([
    'skip' => ['red-skip', 3, [7, 7]],
    'reverse' => ['red-reverse', 3, [7, 7]],
    'draw two' => ['red-draw-two', 3, [9, 7]],
    'round' => ['red-round', 2, [8, 8]],
    'wild' => ['wild', 2, [7, 7]],
    'wild draw four' => ['wild-draw-four', 3, [11, 7]],
]);

it('treats reverse as skip with two players', function () {
    $game = startedGame(2);
    putOnTop($game, 'red-number-5');
    [$card] = giveHand($game, 1, 'red-reverse', 'blue-number-1', 'blue-number-2');

    play($game, 1, $card->id);

    expect($game->turn_seat)->toBe(1);
});

it('asks for a colour with a wild card and then follows it', function () {
    $game = startedGame();
    putOnTop($game, 'red-number-5');
    [$wild] = giveHand($game, 1, 'wild', 'blue-number-1');
    [$red, $teal] = giveHand($game, 2, 'red-number-1', 'teal-number-1');

    expect(fn () => play($game, 1, $wild->id))->toThrow(GameRuleViolation::class);

    play($game, 1, $wild->id, CardColour::Teal);

    expect(fn () => play($game, 2, $red->id))->toThrow(GameRuleViolation::class);

    play($game, 2, $teal->id);

    expect($game->chosen_colour)->toBeNull();
});

it('draws one card and passes the turn', function () {
    $game = startedGame();

    app(DrawCardAction::class)->execute($game, userAt($game, 1));

    expect(handSize($game, 1))->toBe(8)->and($game->refresh()->turn_seat)->toBe(2);
});

it('reshuffles the discard stack when the pile is empty', function () {
    $game = startedGame();
    $game->cards()->pile()->update(['discarded' => true]);
    $top = putOnTop($game, 'red-number-5');

    app(DrawCardAction::class)->execute($game, userAt($game, 1));

    expect(handSize($game, 1))->toBe(8)
        ->and($game->cards()->discardStack()->pluck('id')->all())->toBe([$top->id]);
});

it('keeps going when there is nothing left to draw', function () {
    $game = startedGame();
    $game->cards()->pile()->delete();

    app(DrawCardAction::class)->execute($game, userAt($game, 1));

    expect(handSize($game, 1))->toBe(7)->and($game->refresh()->turn_seat)->toBe(2);
});

it('punishes a forgotten last call', function () {
    $game = startedGame();
    putOnTop($game, 'red-number-5');
    [$card] = giveHand($game, 1, 'red-number-1', 'blue-number-1');
    play($game, 1, $card->id);
    $target = $game->playerFor(userAt($game, 1));

    app(CallOutAction::class)->execute($game, userAt($game, 3), $target->id);

    expect(handSize($game, 1))->toBe(3);
});

it('protects whoever called last in time', function () {
    $game = startedGame();
    putOnTop($game, 'red-number-5');
    [$card] = giveHand($game, 1, 'red-number-1', 'blue-number-1');

    app(CallLastAction::class)->execute($game, userAt($game, 1));
    play($game, 1, $card->id);

    $target = $game->playerFor(userAt($game, 1));

    expect(fn () => app(CallOutAction::class)->execute($game, userAt($game, 3), $target->id))
        ->toThrow(GameRuleViolation::class)
        ->and(handSize($game, 1))->toBe(1);
});

it('ends when a hand is empty', function () {
    $game = startedGame();
    putOnTop($game, 'red-number-5');
    [$card] = giveHand($game, 1, 'red-draw-two');

    play($game, 1, $card->id);

    expect($game->isFinished())->toBeTrue()
        ->and($game->winner->is(userAt($game, 1)))->toBeTrue()
        ->and(fn () => app(DrawCardAction::class)->execute($game, userAt($game, 2)))->toThrow(GameRuleViolation::class);
});

it('deletes tables nobody finished', function () {
    startedGame();
    $this->travel(Game::$staleAfterHours + 1)->hours();
    $fresh = Game::factory()->create();

    $this->artisan('close-stale-games')->assertSuccessful();

    expect(Game::pluck('id')->all())->toBe([$fresh->id]);
});
