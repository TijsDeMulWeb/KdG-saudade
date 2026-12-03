<?php

namespace App\Actions\Games;

use App\Enums\CardColour;
use App\Enums\CardKind;
use App\Games\GameRuleViolation;
use App\Models\Game;
use App\Models\GameCard;
use App\Models\GamePlayer;
use App\Models\User;

class PlayCardAction extends GameAction
{
    public function execute(Game $game, User $user, int $cardId, ?CardColour $colour = null): void
    {
        $this->onGame($game, function (Game $game) use ($user, $cardId, $colour) {
            $player = $this->playerOnTurn($game, $user);

            $card = $player->cards()->with('type')->find($cardId)
                ?? throw new GameRuleViolation(__('You do not hold that card.'));

            if (! $card->fitsOn($game)) {
                throw new GameRuleViolation(__('That card does not fit.'));
            }

            if ($card->type->kind->isWild()) {
                if ($colour === null) {
                    throw new GameRuleViolation(__('Pick a colour.'));
                }
            }

            $this->deck->discard($game, $card);
            $game->chosen_colour = $card->type->kind->isWild() ? $colour : null;

            $cardsLeft = $player->cards()->count();

            if ($cardsLeft === 0) {
                $this->win($game, $user);

                return;
            }

            if ($cardsLeft > 1) {
                $player->update(['called_last' => false]);
            }

            $this->applyEffect($game, $player, $card);
        });
    }

    protected function win(Game $game, User $user): void
    {
        $game->forceFill(['winner_id' => $user->id, 'finished_at' => now(), 'turn_seat' => null])->save();
    }

    protected function applyEffect(Game $game, GamePlayer $player, GameCard $card): void
    {
        $kind = $card->type->kind;
        $steps = 1;

        if ($kind === CardKind::Reverse) {
            $game->direction = -$game->direction;
            $steps = $game->players()->count() === 2 ? 2 : 1;
        }

        if ($kind === CardKind::Skip) {
            $steps = 2;
        }

        $penalty = match ($kind) {
            CardKind::DrawTwo => 2,
            CardKind::WildDrawFour => 4,
            default => 0,
        };

        if ($penalty > 0) {
            $this->deck->draw($game, $game->playerAfter($player->seat), $penalty);
            $steps = 2;
        }

        if ($kind === CardKind::Round) {
            foreach ($game->players()->whereKeyNot($player->id)->get() as $other) {
                $this->deck->draw($game, $other, 1);
            }
        }

        $game->passTurn($steps);
    }
}
