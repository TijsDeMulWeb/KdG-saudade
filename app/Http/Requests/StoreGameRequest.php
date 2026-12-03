<?php

namespace App\Http\Requests;

use App\Models\Game;
use App\Models\Group;

class StoreGameRequest extends GameLocationRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', [Game::class, $this->group()]);
    }

    public function group(): Group
    {
        $group = $this->route('group');

        abort_unless($group instanceof Group, 404);

        return $group;
    }

    protected function locationError(): ?string
    {
        if ($this->group()->openGame() === null) {
            return null;
        }

        return __('This group already has an open table.');
    }
}
