<?php

namespace App\Models;

use App\Suggestions\Coordinates;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property int $id
 * @property int|null $plan_id
 * @property string $name
 * @property string|null $locale
 * @property string|null $username
 * @property bool $is_private
 * @property string|null $bio
 * @property int|null $birth_year
 * @property string|null $avatar_path
 * @property string|null $ics_url
 * @property Carbon|null $ics_synced_at
 * @property string|null $ics_error
 * @property Carbon|null $onboarded_at
 * @property float|null $home_latitude
 * @property float|null $home_longitude
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'username', 'email', 'password', 'is_private', 'bio', 'birth_year', 'avatar_path'])]
#[Hidden(['birth_year', 'home_latitude', 'home_longitude', 'ics_url', 'password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements FilamentUser, HasLocalePreference, PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use HasRoles;
    use Notifiable;
    use PasskeyAuthenticatable;
    use TwoFactorAuthenticatable;

    protected static function booted(): void
    {
        static::deleting(function (User $user) {
            $user->venue?->delete();
            // Meetups that already happened stay, they are other people's memories too.
            $user->organizedInvites()->where('starts_at', '>', now())->get()->each->delete();
            $user->meetupPhotos->each->delete();
        });

        static::deleted(function (User $user) {
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }
        });
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->can('access admin panel');
    }

    public function avatarUrl(): ?string
    {
        if (! $this->avatar_path) {
            return null;
        }

        return Storage::disk('public')->url($this->avatar_path);
    }

    /** @return BelongsToMany<Group, $this> */
    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class)->withTimestamps();
    }

    /** @return HasMany<Group, $this> */
    public function ownedGroups(): HasMany
    {
        return $this->hasMany(Group::class, 'owner_id');
    }

    /** @return HasMany<Invite, $this> */
    public function organizedInvites(): HasMany
    {
        return $this->hasMany(Invite::class, 'organizer_id');
    }

    /** @return HasMany<MeetupPhoto, $this> */
    public function meetupPhotos(): HasMany
    {
        return $this->hasMany(MeetupPhoto::class);
    }

    /** @return BelongsToMany<Badge, $this> */
    public function badges(): BelongsToMany
    {
        return $this->belongsToMany(Badge::class)->withTimestamps();
    }

    /** @return HasMany<Follow, $this> Follows this user started. */
    public function sentFollows(): HasMany
    {
        return $this->hasMany(Follow::class, 'follower_id');
    }

    /** @return HasMany<Follow, $this> Follows aimed at this user. */
    public function receivedFollows(): HasMany
    {
        return $this->hasMany(Follow::class, 'followed_id');
    }

    /** @return HasMany<BusyPeriod, $this> */
    public function busyPeriods(): HasMany
    {
        return $this->hasMany(BusyPeriod::class);
    }

    /** @return HasMany<AvailabilityOverride, $this> */
    public function availabilityOverrides(): HasMany
    {
        return $this->hasMany(AvailabilityOverride::class);
    }

    /** @return HasMany<Swipe, $this> */
    public function swipes(): HasMany
    {
        return $this->hasMany(Swipe::class);
    }

    /** @return HasMany<CategoryScore, $this> */
    public function categoryScores(): HasMany
    {
        return $this->hasMany(CategoryScore::class);
    }

    /** @return BelongsTo<Plan, $this> The plan of a person. Without one they are on the free plan. */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    /** The audience of the plans this account chooses from. */
    public function planAudience(): string
    {
        return $this->can('manage venue') ? Plan::VENUE : Plan::USER;
    }

    public function currentPlan(): Plan
    {
        $plan = $this->planAudience() === Plan::VENUE ? $this->venue?->plan : $this->plan;

        return $plan ?? Plan::findByKey(Plan::defaultKeyFor($this->planAudience()));
    }

    /** @return HasOne<Venue, $this> The profile of a venue account. */
    public function venue(): HasOne
    {
        return $this->hasOne(Venue::class);
    }

    public function homeArea(): ?Coordinates
    {
        if ($this->home_latitude === null || $this->home_longitude === null) {
            return null;
        }

        return new Coordinates($this->home_latitude, $this->home_longitude);
    }

    /** Only stored to two decimals (about a kilometre), so it never points at a front door. */
    public function setHomeArea(?Coordinates $home): void
    {
        $this->forceFill([
            'home_latitude' => $home ? round($home->latitude, 2) : null,
            'home_longitude' => $home ? round($home->longitude, 2) : null,
        ])->save();
    }

    public function needsOnboarding(): bool
    {
        return $this->onboarded_at === null;
    }

    public function hasCalendarFeed(): bool
    {
        return $this->ics_url !== null;
    }

    /** @param Builder<User> $query */
    #[Scope]
    protected function withCalendarFeed(Builder $query): void
    {
        $query->whereNotNull('ics_url');
    }

    public function isFriendsWith(User $other): bool
    {
        return User::whereKey($other->id)->friendsOf($this)->exists();
    }

    /** The viewer's follow of this user, based on relations loaded by the withFollowStateFor scope. */
    public function followByViewer(): ?Follow
    {
        return $this->receivedFollows->first();
    }

    /** This user's follow of the viewer, based on relations loaded by the withFollowStateFor scope. */
    public function followOfViewer(): ?Follow
    {
        return $this->sentFollows->first();
    }

    /** @param Builder<User> $query */
    #[Scope]
    protected function followedBy(Builder $query, User $user): void
    {
        $query->whereHas('receivedFollows', fn (Builder $follows) => $follows->where('follower_id', $user->id)->whereNotNull('accepted_at'));
    }

    /** @param Builder<User> $query */
    #[Scope]
    protected function followersOf(Builder $query, User $user): void
    {
        $query->whereHas('sentFollows', fn (Builder $follows) => $follows->where('followed_id', $user->id)->whereNotNull('accepted_at'));
    }

    /** @param Builder<User> $query */
    #[Scope]
    protected function friendsOf(Builder $query, User $user): void
    {
        $query->followedBy($user)->followersOf($user);
    }

    /**
     * Matches the start of a username or any part of a name.
     *
     * @param  Builder<User>  $query
     */
    #[Scope]
    protected function matching(Builder $query, string $term): void
    {
        $query->where(function (Builder $query) use ($term) {
            $query
                ->where('username', 'like', "{$term}%")
                ->orWhere('name', 'like', "%{$term}%");
        });
    }

    /**
     * People followed by those the viewer follows, whom the viewer does not follow yet.
     *
     * @param  Builder<User>  $query
     */
    #[Scope]
    protected function suggestedFor(Builder $query, User $viewer): void
    {
        $followedIds = $viewer->sentFollows()->accepted()->pluck('followed_id');

        $fromPeopleTheViewerFollows = fn (Builder $follows) => $follows->whereNotNull('accepted_at')->whereIn('follower_id', $followedIds);

        $query
            ->whereKeyNot($viewer->id)
            ->whereDoesntHave('receivedFollows', fn (Builder $follows) => $follows->where('follower_id', $viewer->id))
            ->whereHas('receivedFollows', $fromPeopleTheViewerFollows)
            ->withCount(['receivedFollows as shared_connections_count' => $fromPeopleTheViewerFollows])
            ->orderByDesc('shared_connections_count');
    }

    /** @param Builder<User> $query */
    #[Scope]
    protected function withFollowStateFor(Builder $query, User $viewer): void
    {
        $query->with([
            'receivedFollows' => fn ($follows) => $follows->where('follower_id', $viewer->id),
            'sentFollows' => fn ($follows) => $follows->where('followed_id', $viewer->id),
        ]);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_private' => 'boolean',
            'ics_url' => 'encrypted',
            'ics_synced_at' => 'datetime',
            'onboarded_at' => 'datetime',
            'home_latitude' => 'float',
            'home_longitude' => 'float',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }

    /** Messages are written in the language of whoever receives them. */
    public function preferredLocale(): string
    {
        return $this->locale ?? config('app.fallback_locale');
    }
}
