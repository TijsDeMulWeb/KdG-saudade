<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $game_id
 * @property int $user_id
 * @property int $seat
 * @property bool $called_last
 * @property-read User $user
 */
#[Fillable(['user_id', 'seat', 'called_last'])]
class GamePlayer extends Model
{
    /** @return BelongsTo<Game, $this> */
    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<GameCard, $this> */
    public function cards(): HasMany
    {
        return $this->hasMany(GameCard::class);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'seat' => 'integer',
            'called_last' => 'boolean',
        ];
    }
}
