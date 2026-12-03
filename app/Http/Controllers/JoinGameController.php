<?php

namespace App\Http\Controllers;

use App\Actions\Games\JoinGameAction;
use App\Games\GameRuleViolation;
use App\Http\Requests\JoinGameRequest;
use App\Models\Game;
use Illuminate\Http\RedirectResponse;

class JoinGameController extends Controller
{
    public function __invoke(JoinGameRequest $request, Game $game, JoinGameAction $joinGame): RedirectResponse
    {
        try {
            $joinGame->execute($game, $request->user());
        } catch (GameRuleViolation $violation) {
            return back()->withErrors(['location' => $violation->getMessage()]);
        }

        return redirect()->route('games.show', $game);
    }
}
