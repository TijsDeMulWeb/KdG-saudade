<?php

namespace App\Actions\Games;

use App\Games\GameRuleViolation;
use App\Models\Game;
use App\Models\User;

class CallLastAction extends GameAction
{
    public function execute(Game $game, User $user): void
    {
        $this->onGame($game, function (Game $game) use ($user) {
            $player = $this->playerIn($game, $user);

            if (! $game->mayCallLast($player)) {
                throw new GameRuleViolation(__('You still have too many cards.'));
            }

            $player->update(['called_last' => true]);
        });
    }
}
