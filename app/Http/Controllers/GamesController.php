<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGameRequest;
use App\Models\Game;
use App\Models\Group;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class GamesController extends Controller
{
    public function store(StoreGameRequest $request, Group $group): RedirectResponse
    {
        $position = $request->coordinates();

        $game = Game::create([
            'group_id' => $group->id,
            'host_id' => $request->user()->id,
            'latitude' => $position->latitude,
            'longitude' => $position->longitude,
        ]);

        return redirect()->route('games.show', $game);
    }

    public function show(Game $game): View
    {
        return view('games.show', ['game' => $game]);
    }

    public function destroy(Game $game): RedirectResponse
    {
        $game->delete();

        return redirect()
            ->route('groups.show', $game->group_id)
            ->with('status', __('The table is closed.'));
    }
}
