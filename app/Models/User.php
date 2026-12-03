<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property int $id
 * @property string $name
 * @property string|null $username
 * @property bool $is_private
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
#[Fillable(['name', 'username', 'email', 'password', 'is_private'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use HasRoles;
    use Notifiable;
    use PasskeyAuthenticatable;
    use TwoFactorAuthenticatable;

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
}
