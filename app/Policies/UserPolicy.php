<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewApp(User $user): bool
    {
        return $user->can('use app');
    }

    public function viewVenueDashboard(User $user): bool
    {
        return $user->can('manage venue');
    }
}
