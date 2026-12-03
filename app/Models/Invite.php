<?php

namespace App\Models;

use App\Enums\RsvpStatus;
use Database\Factories\InviteFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * A planned meetup and who was asked to come.
 *
 * @property int $id
 * @property int|null $organizer_id
 * @property int|null $group_id
 * @property int|null $venue_id
 * @property int|null $event_id
 * @property int|null $category_id
 * @property string $title
 * @property string $location
 * @property Carbon $starts_at
 * @property Carbon $ends_at
 * @property string|null $note
 * @property bool $suggested
 * @property bool $promoted
 * @property-read User|null $organizer
 * @property-read Group|null $group
 * @property-read Venue|null $venue
 */
#[Fillable(['group_id', 'venue_id', 'event_id', 'category_id', 'title', 'location', 'starts_at', 'ends_at', 'note', 'suggested', 'promoted'])]
class Invite extends Model
{
    /** @use HasFactory<InviteFactory> */
    use HasFactory;

    public static int $minimumToMeet = 2;

    protected static function booted(): void
    {
        static::deleting(fn (Invite $invite) => $invite->photos->each->delete());
    }

    /** @return HasMany<MeetupPhoto, $this> */
    public function photos(): HasMany
    {
        return $this->hasMany(MeetupPhoto::class);
    }

    public function organizerName(): string
    {
        return $this->organizer->name ?? __('Someone who left');
    }

    public function acceptedCount(): int
    {
        return $this->invitees()->withStatus(RsvpStatus::Accepted)->count();
    }

    public function isHappening(): bool
    {
        return $this->hasStarted() && ! $this->hasEnded();
    }

    public function hasAccepted(User $user): bool
    {
        return $this->invitees()->where('user_id', $user->id)->withStatus(RsvpStatus::Accepted)->exists();
    }

    /** It only counts as a meetup once somebody joins the organizer. */
    public function isOn(): bool
    {
        return $this->acceptedCount() >= self::$minimumToMeet;
    }

    /** @param Builder<Invite> $query */
    #[Scope]
    protected function confirmed(Builder $query): void
    {
        $query->whereHas('invitees', fn (Builder $invitees) => $invitees
            ->whereRelation('status', 'key', RsvpStatus::Accepted->value), '>=', self::$minimumToMeet);
    }

    /** @return BelongsTo<User, $this> */
    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    /** @return BelongsTo<Group, $this> */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /** @return BelongsTo<Venue, $this> */
    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    /** @return HasMany<Invitee, $this> */
    public function invitees(): HasMany
    {
        return $this->hasMany(Invitee::class);
    }

    public function inviteeFor(User $user): ?Invitee
    {
        return $this->invitees()->where('user_id', $user->id)->first();
    }

    public function hasStarted(): bool
    {
        return $this->starts_at->lte(now());
    }

    public function hasEnded(): bool
    {
        return $this->ends_at->lte(now());
    }

    public function periodLabel(): string
    {
        $endFormat = $this->ends_at->isSameDay($this->starts_at) ? 'H:i' : 'D j M H:i';

        return __(':from to :until', [
            'from' => $this->starts_at->translatedFormat('D j M H:i'),
            'until' => $this->ends_at->translatedFormat($endFormat),
        ]);
    }

    /** @param Builder<Invite> $query */
    #[Scope]
    protected function forInvitee(Builder $query, User $user): void
    {
        $query->whereHas('invitees', fn (Builder $invitees) => $invitees->where('user_id', $user->id));
    }

    /** @param Builder<Invite> $query */
    #[Scope]
    protected function acceptedBy(Builder $query, User $user): void
    {
        $query->whereHas('invitees', fn (Builder $invitees) => $invitees
            ->where('user_id', $user->id)
            ->whereRelation('status', 'key', RsvpStatus::Accepted->value));
    }

    /** @param Builder<Invite> $query */
    #[Scope]
    protected function notDeclinedBy(Builder $query, User $user): void
    {
        $query->whereHas('invitees', fn (Builder $invitees) => $invitees
            ->where('user_id', $user->id)
            ->whereRelation('status', 'key', '!=', RsvpStatus::Declined->value));
    }

    /** @param Builder<Invite> $query */
    #[Scope]
    protected function upcoming(Builder $query): void
    {
        $query->where('ends_at', '>', now())->orderBy('starts_at');
    }

    /** @param Builder<Invite> $query */
    #[Scope]
    protected function past(Builder $query): void
    {
        $query->where('ends_at', '<=', now())->orderByDesc('starts_at');
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'suggested' => 'boolean',
            'promoted' => 'boolean',
        ];
    }
}
