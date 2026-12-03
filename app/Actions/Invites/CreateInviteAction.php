<?php

namespace App\Actions\Invites;

use App\Enums\RsvpStatus;
use App\Events\InviteCreated;
use App\Models\Invite;
use App\Models\User;
use App\Notifications\InviteReceived;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;

class CreateInviteAction
{
    /**
     * @param  array<string, mixed>  $attributes
     * @param  Collection<int, User>  $guests
     */
    public function execute(User $organizer, array $attributes, Collection $guests): Invite
    {
        $invite = new Invite($attributes);
        $invite->organizer()->associate($organizer);
        $invite->save();

        $invite->invitees()->create([
            'user_id' => $organizer->id,
            'invite_status_id' => RsvpStatus::Accepted->status()->id,
            'responded_at' => now(),
        ]);

        $pending = RsvpStatus::Pending->status();
        $guests = $guests->reject(fn (User $guest) => $guest->is($organizer))->values();

        foreach ($guests as $guest) {
            $invite->invitees()->create(['user_id' => $guest->id, 'invite_status_id' => $pending->id]);
        }

        Notification::send($guests, new InviteReceived($invite));

        InviteCreated::dispatch($invite);

        return $invite;
    }
}
