<?php

namespace App\Concerns;

use App\Models\Group;
use App\Models\User;
use Illuminate\Validation\Rule;

trait GroupValidationRules
{
    /** @return array<string, array<int, mixed>> */
    protected function groupRules(User $owner): array
    {
        $maximumFriends = Group::$maximumMembers - 1;
        $minimumFriends = Group::$minimumMembers - 1;

        return [
            'name' => ['required', 'string', 'max:50'],
            'members' => ['required', 'array', "min:{$minimumFriends}", "max:{$maximumFriends}"],
            'members.*' => ['integer', 'distinct', Rule::in(User::friendsOf($owner)->pluck('id')->all())],
        ];
    }

    /** @return array<string, string> */
    protected function groupMessages(): array
    {
        return [
            'members.required' => __('Pick at least one friend.'),
            'members.max' => __('A group has at most :count people, including you.', ['count' => Group::$maximumMembers]),
            'members.*.in' => __('You can only add friends.'),
        ];
    }
}
