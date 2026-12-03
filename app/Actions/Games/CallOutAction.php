<?php

namespace App\Actions\Games;

use App\Games\GameRuleViolation;
use App\Models\Game;
use App\Models\User;

class CallOutAction extends GameAction
{
    protected static int $penalty = 2;

    public function execute(Game $game, User $caller, int $targetId): void
    {
        $this->onGame($game, function (Game $game) use ($caller, $targetId) {
            $player = $this->playerIn($game, $caller);
            $target = $game->players()->whereKeyNot($player->id)->find($targetId);

            if ($target === null) {
                throw new GameRuleViolation(__('You can\'t call out that player.'));
            }

            if (! $game->mayBeCalledOut($target)) {
                throw new GameRuleViolation(__('You can\'t call out that player.'));
            }

            $this->deck->draw($game, $target, self::$penalty);
        });
    }
}
