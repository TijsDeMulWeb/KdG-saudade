<?php

namespace App\Actions\Games;

use App\Games\GameRuleViolation;
use App\Models\Game;

class StartGameAction extends GameAction
{
    public function execute(Game $game): void
    {
        $this->onGame($game, function (Game $game) {
            if (! $game->isWaiting()) {
                throw new GameRuleViolation(__('This game already started.'));
            }

            $players = $game->players()->get();

            if ($players->count() < Game::$minimumPlayers) {
                throw new GameRuleViolation(__('You need at least :count players.', ['count' => Game::$minimumPlayers]));
            }

            $this->deck->build($game);

            foreach ($players as $player) {
                $this->deck->draw($game, $player, Game::$handSize);
            }

            $this->deck->openDiscardStack($game);

            // Nobody can join anymore, so there is no reason to keep the host's position.
            $game->forceFill([
                'turn_seat' => $players->first()?->seat,
                'started_at' => now(),
                'latitude' => null,
                'longitude' => null,
            ])->save();
        });
    }
}
