<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewApp(User $user): bool
    {
        return $user->can('use app');
    }

    public function befriend(User $user, User $other): bool
    {
        if ($user->is($other)) {
            return false;
        }

        if (! $this->viewApp($user)) {
            return false;
        }

        return $this->viewApp($other);
    }

    public function unfriend(User $user, User $other): bool
    {
        return $user->isFriendsWith($other);
    }

    public function viewVenueDashboard(User $user): bool
    {
        return $user->can('manage venue');
    }
}
