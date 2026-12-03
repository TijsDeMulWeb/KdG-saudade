<?php

namespace App\Actions\Games;

use App\Games\Deck;
use App\Games\GameRuleViolation;
use App\Models\Game;
use App\Models\GamePlayer;
use App\Models\User;
use Closure;

abstract class GameAction
{
    public function __construct(protected Deck $deck) {}

    /**
     * Runs a move on a locked, fresh copy of the game, so two phones can't act on the same turn.
     *
     * @param  Closure(Game): void  $move
     */
    protected function onGame(Game $game, Closure $move): void
    {
        $game->getConnection()->transaction(fn () => $move(Game::lockForUpdate()->findOrFail($game->id)));

        $game->refresh();
    }

    protected function playerIn(Game $game, User $user): GamePlayer
    {
        if (! $game->isPlaying()) {
            throw new GameRuleViolation(__('This game is not being played.'));
        }

        return $game->playerFor($user) ?? throw new GameRuleViolation(__('You are not at this table.'));
    }

    protected function playerOnTurn(Game $game, User $user): GamePlayer
    {
        $player = $this->playerIn($game, $user);

        if ($player->seat !== $game->turn_seat) {
            throw new GameRuleViolation(__('It is not your turn.'));
        }

        return $player;
    }
}
