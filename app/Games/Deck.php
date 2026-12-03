<?php

namespace App\Games;

use App\Enums\CardKind;
use App\Models\CardType;
use App\Models\Game;
use App\Models\GameCard;
use App\Models\GamePlayer;

class Deck
{
    public function build(Game $game): void
    {
        $cards = CardType::all()
            ->flatMap(fn (CardType $type) => array_fill(0, $type->copies, $type->id))
            ->shuffle()
            ->values()
            ->map(fn (int $typeId, int $position) => ['card_type_id' => $typeId, 'position' => $position]);

        $game->cards()->createMany($cards->all());
    }

    public function openDiscardStack(Game $game): void
    {
        $card = $game->cards()->pile()->whereRelation('type', 'kind', CardKind::Number->value)->firstOrFail();

        $this->discard($game, $card);
    }

    public function discard(Game $game, GameCard $card): void
    {
        $card->update([
            'game_player_id' => null,
            'discarded' => true,
            'position' => (int) $game->cards()->discardStack()->max('position') + 1,
        ]);
    }

    /** Gives as many cards as are left, which can be fewer than asked for. */
    public function draw(Game $game, GamePlayer $player, int $count): void
    {
        for ($drawn = 0; $drawn < $count; $drawn++) {
            $card = $game->cards()->pile()->first() ?? $this->reshuffle($game);

            if ($card === null) {
                break;
            }

            $card->update(['game_player_id' => $player->id]);
        }

        $player->update(['called_last' => false]);
    }

    /** Turns everything under the top card into a new pile. */
    protected function reshuffle(Game $game): ?GameCard
    {
        $top = $game->topCard();

        $game->cards()
            ->discardStack()
            ->whereKeyNot($top?->id)
            ->get()
            ->shuffle()
            ->values()
            ->each(fn (GameCard $card, int $position) => $card->update(['discarded' => false, 'position' => $position]));

        return $game->cards()->pile()->first();
    }
}
