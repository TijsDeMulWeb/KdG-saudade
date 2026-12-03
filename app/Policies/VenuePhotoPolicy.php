<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VenuePhoto;

class VenuePhotoPolicy
{
    public function delete(User $user, VenuePhoto $photo): bool
    {
        return $user->can('update', $photo->venue);
    }
}
