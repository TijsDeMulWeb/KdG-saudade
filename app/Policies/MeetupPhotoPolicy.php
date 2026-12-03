<?php

namespace App\Policies;

use App\Models\MeetupPhoto;
use App\Models\User;

class MeetupPhotoPolicy
{
    /** Only whoever uploaded it decides whether it shows on their profile. */
    public function update(User $user, MeetupPhoto $photo): bool
    {
        return $photo->user_id === $user->id;
    }

    public function delete(User $user, MeetupPhoto $photo): bool
    {
        return $photo->user_id === $user->id || $photo->invite->organizer_id === $user->id;
    }
}
