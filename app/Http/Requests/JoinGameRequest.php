<?php

namespace App\Http\Requests;

use App\Models\Game;

class JoinGameRequest extends GameLocationRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('join', $this->game());
    }

    public function game(): Game
    {
        $game = $this->route('game');

        abort_unless($game instanceof Game, 404);

        return $game;
    }

    protected function locationError(): ?string
    {
        $game = $this->game();

        if ($game->isWithinReach($this->coordinates())) {
            return null;
        }

        return __('You are too far from the table. Get within :meters m of :name.', [
            'meters' => Game::$reachInMeters,
            'name' => $game->host->name,
        ]);
    }
}
