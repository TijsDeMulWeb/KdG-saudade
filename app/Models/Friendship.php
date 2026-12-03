<?php

namespace App\Models;

use Database\Factories\FriendshipFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $requester_id
 * @property int $addressee_id
 * @property Carbon|null $accepted_at
 */
#[Fillable(['requester_id', 'addressee_id', 'accepted_at'])]
class Friendship extends Model
{
    /** @use HasFactory<FriendshipFactory> */
    use HasFactory;

    /** @return BelongsTo<User, $this> */
    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    /** @return BelongsTo<User, $this> */
    public function addressee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'addressee_id');
    }

    public function isPending(): bool
    {
        return $this->accepted_at === null;
    }

    public function accept(): void
    {
        $this->update(['accepted_at' => now()]);
    }

    /** @param Builder<Friendship> $query */
    #[Scope]
    protected function pending(Builder $query): void
    {
        $query->whereNull('accepted_at');
    }

    /** @param Builder<Friendship> $query */
    #[Scope]
    protected function accepted(Builder $query): void
    {
        $query->whereNotNull('accepted_at');
    }

    /** @param Builder<Friendship> $query */
    #[Scope]
    protected function between(Builder $query, User $first, User $second): void
    {
        $query->where(function (Builder $query) use ($first, $second) {
            $query
                ->where(['requester_id' => $first->id, 'addressee_id' => $second->id])
                ->orWhere(fn (Builder $reverse) => $reverse->where(['requester_id' => $second->id, 'addressee_id' => $first->id]));
        });
    }

    protected function casts(): array
    {
        return ['accepted_at' => 'datetime'];
    }
}
