<?php

use App\Models\CardType;
use App\Models\Game;

it('has a full deck of card types', function () {
    expect((int) CardType::sum('copies'))->toBe(112)
        ->and(CardType::count())->toBe(58);
});

it('seats the host at a new table', function () {
    $game = Game::factory()->create();

    expect($game->playerFor($game->host)->seat)->toBe(1)
        ->and($game->isWaiting())->toBeTrue()
        ->and(Game::open()->count())->toBe(1);

    $this->travel(Game::$staleAfterHours + 1)->hours();

    expect(Game::open()->count())->toBe(0)
        ->and(Game::stale()->count())->toBe(1);
});
