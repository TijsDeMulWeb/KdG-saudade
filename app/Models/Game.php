<?php

namespace App\Models;

use App\Enums\CardColour;
use App\Suggestions\Coordinates;
use Database\Factories\GameFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $group_id
 * @property int $host_id
 * @property int|null $winner_id
 * @property float|null $latitude
 * @property float|null $longitude
 * @property int|null $turn_seat
 * @property int $direction
 * @property CardColour|null $chosen_colour
 * @property Carbon|null $started_at
 * @property Carbon|null $finished_at
 * @property Carbon $created_at
 * @property-read Group $group
 * @property-read User $host
 * @property-read User|null $winner
 */
#[Fillable(['group_id', 'host_id', 'latitude', 'longitude'])]
class Game extends Model
{
    /** @use HasFactory<GameFactory> */
    use HasFactory;

    public static int $minimumPlayers = 2;

    public static int $maximumPlayers = 6;

    public static int $handSize = 7;

    public static int $reachInMeters = 300;

    public static int $staleAfterHours = 3;

    protected static function booted(): void
    {
        static::created(fn (Game $game) => $game->seat($game->host));
    }

    /** @return BelongsTo<Group, $this> */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /** @return BelongsTo<User, $this> */
    public function host(): BelongsTo
    {
        return $this->belongsTo(User::class, 'host_id');
    }

    /** @return BelongsTo<User, $this> */
    public function winner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'winner_id');
    }

    /** @return HasMany<GamePlayer, $this> */
    public function players(): HasMany
    {
        return $this->hasMany(GamePlayer::class)->orderBy('seat');
    }

    /** @return HasMany<GameCard, $this> */
    public function cards(): HasMany
    {
        return $this->hasMany(GameCard::class);
    }

    /** @param Builder<Game> $query */
    #[Scope]
    protected function open(Builder $query): void
    {
        $query->whereNull('finished_at')->where('created_at', '>', now()->subHours(self::$staleAfterHours));
    }

    /** @param Builder<Game> $query */
    #[Scope]
    protected function stale(Builder $query): void
    {
        $query->whereNull('finished_at')->where('created_at', '<=', now()->subHours(self::$staleAfterHours));
    }

    public function seat(User $user): GamePlayer
    {
        return $this->players()->create([
            'user_id' => $user->id,
            'seat' => (int) $this->players()->max('seat') + 1,
        ]);
    }

    public function playerFor(User $user): ?GamePlayer
    {
        return $this->players()->where('user_id', $user->id)->first();
    }

    public function turnPlayer(): ?GamePlayer
    {
        return $this->players()->where('seat', $this->turn_seat)->first();
    }

    public function topCard(): ?GameCard
    {
        return $this->cards()->discardStack()->with('type')->reorder('position', 'desc')->first();
    }

    public function isWaiting(): bool
    {
        return $this->started_at === null;
    }

    public function isPlaying(): bool
    {
        return $this->started_at !== null && $this->finished_at === null;
    }

    public function isFinished(): bool
    {
        return $this->finished_at !== null;
    }

    public function isFull(): bool
    {
        return $this->players()->count() >= self::$maximumPlayers;
    }

    public function isWithinReach(Coordinates $position): bool
    {
        if ($this->latitude === null || $this->longitude === null) {
            return false;
        }

        $host = new Coordinates($this->latitude, $this->longitude);

        return $host->kilometersTo($position) * 1000 <= self::$reachInMeters;
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'turn_seat' => 'integer',
            'direction' => 'integer',
            'chosen_colour' => CardColour::class,
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }
}
