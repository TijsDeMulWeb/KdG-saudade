<?php

namespace App\Models;

use Database\Factories\FollowFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $follower_id
 * @property int $followed_id
 * @property Carbon|null $accepted_at
 */
#[Fillable(['follower_id', 'followed_id', 'accepted_at'])]
class Follow extends Model
{
    /** @use HasFactory<FollowFactory> */
    use HasFactory;

    /** Groups only hold friends of their owner, so ending a follow also ends those memberships. */
    protected static function booted(): void
    {
        static::deleted(function (Follow $follow) {
            if ($follow->isPending()) {
                return;
            }

            $follow->removeFromGroups($follow->follower, $follow->followed);
            $follow->removeFromGroups($follow->followed, $follow->follower);
        });
    }

    protected function removeFromGroups(User $member, User $owner): void
    {
        $member->groups()->detach($owner->ownedGroups()->pluck('id'));
    }

    /** @return BelongsTo<User, $this> */
    public function follower(): BelongsTo
    {
        return $this->belongsTo(User::class, 'follower_id');
    }

    /** @return BelongsTo<User, $this> */
    public function followed(): BelongsTo
    {
        return $this->belongsTo(User::class, 'followed_id');
    }

    public function isPending(): bool
    {
        return $this->accepted_at === null;
    }

    public function accept(): void
    {
        $this->update(['accepted_at' => now()]);
    }

    /** @param Builder<Follow> $query */
    #[Scope]
    protected function pending(Builder $query): void
    {
        $query->whereNull('accepted_at');
    }

    /** @param Builder<Follow> $query */
    #[Scope]
    protected function accepted(Builder $query): void
    {
        $query->whereNotNull('accepted_at');
    }

    protected function casts(): array
    {
        return ['accepted_at' => 'datetime'];
    }
}
