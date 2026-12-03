<?php

use App\Actions\Games\StartGameAction;
use App\Models\CardType;
use App\Models\Game;
use App\Models\GameCard;
use App\Models\User;

function startedGame(int $players = 3): Game
{
    $game = Game::factory()->create();

    foreach (User::factory()->count($players - 1)->create() as $user) {
        $game->seat($user);
    }

    $game->group->members()->syncWithoutDetaching($game->players()->pluck('user_id'));

    app(StartGameAction::class)->execute($game);

    return $game->refresh();
}

function userAt(Game $game, int $seat): User
{
    return $game->players()->where('seat', $seat)->sole()->user;
}

function handSize(Game $game, int $seat): int
{
    return $game->players()->where('seat', $seat)->sole()->cards()->count();
}

/** Replaces a hand with exactly these cards. */
function giveHand(Game $game, int $seat, string ...$keys): array
{
    $player = $game->players()->where('seat', $seat)->sole();
    $player->cards()->update(['game_player_id' => null]);

    return array_map(function (string $key) use ($game, $player) {
        $card = $game->cards()->pile()->whereRelation('type', 'key', $key)->first()
            ?? $game->cards()->create(['card_type_id' => CardType::where('key', $key)->sole()->id, 'position' => 0]);

        $card->update(['game_player_id' => $player->id]);

        return $card;
    }, $keys);
}

function putOnTop(Game $game, string $key): GameCard
{
    return $game->cards()->create([
        'card_type_id' => CardType::where('key', $key)->sole()->id,
        'discarded' => true,
        'position' => 1000,
    ]);
}
