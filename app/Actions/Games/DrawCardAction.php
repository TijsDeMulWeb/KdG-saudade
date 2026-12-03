<?php

namespace App\Actions\Games;

use App\Models\Game;
use App\Models\User;

class DrawCardAction extends GameAction
{
    public function execute(Game $game, User $user): void
    {
        $this->onGame($game, function (Game $game) use ($user) {
            $this->deck->draw($game, $this->playerOnTurn($game, $user), 1);

            $game->passTurn();
        });
    }
}
