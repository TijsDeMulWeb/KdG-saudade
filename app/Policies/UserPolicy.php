<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewApp(User $user): bool
    {
        return $user->can('use app');
    }

    public function manageAvailability(User $user): bool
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

    public function follow(User $user, User $other): bool
    {
        if ($user->is($other)) {
            return false;
        }

        return $this->viewProfile($user, $other);
    }

    public function viewVenueDashboard(User $user): bool
    {
        return $user->can('manage venue');
    }
}
