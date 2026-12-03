<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('access admin panel');
    }

    public function create(User $user): bool
    {
        return $user->can('access admin panel');
    }

    public function update(User $user, Category $category): bool
    {
        return $user->can('access admin panel');
    }

    /** Deleting a category in use would take events, idea cards and swipes with it. */
    public function delete(User $user, Category $category): bool
    {
        return $user->can('access admin panel')
            && $category->events()->doesntExist()
            && $category->ideaCards()->doesntExist();
    }
}
