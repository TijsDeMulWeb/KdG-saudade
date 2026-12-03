<?php

namespace App\Http\Controllers;

use App\Actions\Games\StartGameAction;
use App\Games\GameRuleViolation;
use App\Models\Game;
use Illuminate\Http\RedirectResponse;

class StartGameController extends Controller
{
    public function __invoke(Game $game, StartGameAction $startGame): RedirectResponse
    {
        try {
            $startGame->execute($game);
        } catch (GameRuleViolation $violation) {
            return back()->withErrors(['game' => $violation->getMessage()]);
        }

        return redirect()->route('games.show', $game);
    }
}
