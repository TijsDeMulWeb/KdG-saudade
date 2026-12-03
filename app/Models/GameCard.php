<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $game_id
 * @property int $card_type_id
 * @property int|null $game_player_id
 * @property bool $discarded
 * @property int $position
 * @property-read CardType $type
 */
#[Fillable(['card_type_id', 'game_player_id', 'discarded', 'position'])]
#[WithoutTimestamps]
class GameCard extends Model
{
    /** @return BelongsTo<CardType, $this> */
    public function type(): BelongsTo
    {
        return $this->belongsTo(CardType::class, 'card_type_id');
    }

    /** @param Builder<GameCard> $query */
    #[Scope]
    protected function pile(Builder $query): void
    {
        $query->whereNull('game_player_id')->where('discarded', false)->orderBy('position');
    }

    /** @param Builder<GameCard> $query */
    #[Scope]
    protected function discardStack(Builder $query): void
    {
        $query->where('discarded', true)->orderBy('position');
    }

    /** Wild cards always fit, others need the colour in play, or the same number or symbol. */
    public function fitsOn(Game $game): bool
    {
        if ($this->type->kind->isWild()) {
            return true;
        }

        $top = $game->topCard()?->type;

        if ($top === null) {
            return false;
        }

        if ($this->type->colour === ($game->chosen_colour ?? $top->colour)) {
            return true;
        }

        if ($this->type->kind !== $top->kind) {
            return false;
        }

        return $this->type->number === $top->number;
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'discarded' => 'boolean',
            'position' => 'integer',
        ];
    }
}
