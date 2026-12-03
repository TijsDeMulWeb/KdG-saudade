<?php

namespace App\Models;

use App\Enums\RsvpStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $invite_id
 * @property int $user_id
 * @property int $invite_status_id
 * @property Carbon|null $responded_at
 * @property Carbon|null $checked_in_at
 * @property-read Invite $invite
 * @property-read User $user
 * @property-read InviteStatus $status
 */
#[Fillable(['user_id', 'invite_status_id', 'responded_at', 'checked_in_at'])]
class Invitee extends Model
{
    /** @return BelongsTo<Invite, $this> */
    public function invite(): BelongsTo
    {
        return $this->belongsTo(Invite::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<InviteStatus, $this> */
    public function status(): BelongsTo
    {
        return $this->belongsTo(InviteStatus::class, 'invite_status_id');
    }

    public function rsvp(): RsvpStatus
    {
        return RsvpStatus::from($this->status->key);
    }

    /** @param Builder<Invitee> $query */
    #[Scope]
    protected function withStatus(Builder $query, RsvpStatus $status): void
    {
        $query->whereRelation('status', 'key', $status->value);
    }

    /** @param Builder<Invitee> $query */
    #[Scope]
    protected function checkedIn(Builder $query): void
    {
        $query->whereNotNull('checked_in_at');
    }

    /**
     * Everyone but the organizer, who is coming by definition.
     *
     * @param  Builder<Invitee>  $query
     */
    #[Scope]
    protected function guests(Builder $query): void
    {
        $query->whereHas('invite', fn (Builder $invite) => $invite->where(fn (Builder $invite) => $invite
            ->whereNull('invites.organizer_id')
            ->orWhereColumn('invites.organizer_id', '!=', 'invitees.user_id')));
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['responded_at' => 'datetime', 'checked_in_at' => 'datetime'];
    }
}
