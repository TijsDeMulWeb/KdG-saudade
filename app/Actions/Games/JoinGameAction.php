<?php

namespace App\Actions\Games;

use App\Games\GameRuleViolation;
use App\Models\Game;
use App\Models\User;

class JoinGameAction extends GameAction
{
    public function execute(Game $game, User $user): void
    {
        $this->onGame($game, function (Game $game) use ($user) {
            if ($game->playerFor($user) !== null) {
                return;
            }

            if (! $game->isJoinable()) {
                throw new GameRuleViolation(__('You can\'t join this table anymore.'));
            }

            $game->seat($user);
        });
    }
}
