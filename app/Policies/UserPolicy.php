<?php

namespace App\Policies;

use App\Enums\PlanFeature;
use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('access admin panel');
    }

    /** Accounts are made by registering. */
    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, User $other): bool
    {
        return $user->can('access admin panel');
    }

    /** Deleting your own account happens in settings. */
    public function delete(User $user, User $other): bool
    {
        return $user->can('access admin panel') && ! $user->is($other);
    }

    public function viewApp(User $user): bool
    {
        return $user->can('use app');
    }

    public function manageAvailability(User $user): bool
    {
        return $user->can('use app');
    }

    public function manageHomeArea(User $user): bool
    {
        return $user->can('use app');
    }

    public function viewProfile(User $user, User $other): bool
    {
        if (! $this->viewApp($user)) {
            return false;
        }

        if ($user->is($other)) {
            return true;
        }

        return $other->can('be discoverable');
    }

    /** Badges and photos on a private profile are for followers. */
    public function viewActivity(User $user, User $other): bool
    {
        if ($user->is($other) || ! $other->is_private) {
            return true;
        }

        return $user->sentFollows()->accepted()->where('followed_id', $other->id)->exists();
    }

    public function follow(User $user, User $other): bool
    {
        if ($user->is($other)) {
            return false;
        }

        return $this->viewProfile($user, $other);
    }

    /** People on a paid plan see no promoted suggestions or featured map pins. */
    public function hidePromotions(User $user): bool
    {
        return $user->currentPlan()->hasFeature(PlanFeature::HidePromotions);
    }

    public function viewVenueDashboard(User $user): bool
    {
        return $user->can('manage venue');
    }
}
