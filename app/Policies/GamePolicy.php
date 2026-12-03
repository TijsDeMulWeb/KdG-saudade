<?php

namespace App\Policies;

use App\Models\Game;
use App\Models\Group;
use App\Models\User;

class GamePolicy
{
    public function create(User $user, Group $group): bool
    {
        return $user->can('use app') && $group->hasMember($user);
    }

    /** Players lose access when they leave the group. */
    public function view(User $user, Game $game): bool
    {
        return $game->group->hasMember($user) && $game->playerFor($user) !== null;
    }

    public function join(User $user, Game $game): bool
    {
        if (! $this->create($user, $game->group)) {
            return false;
        }

        if (! $game->isJoinable()) {
            return false;
        }

        return $game->playerFor($user) === null;
    }

    public function start(User $user, Game $game): bool
    {
        return $this->delete($user, $game) && $game->isWaiting();
    }

    public function delete(User $user, Game $game): bool
    {
        return $game->host_id === $user->id && $this->view($user, $game);
    }
}
