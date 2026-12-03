<?php

namespace Database\Factories;

use App\Enums\RsvpStatus;
use App\Models\Invite;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Invite> */
class InviteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'organizer_id' => User::factory(),
            'title' => fake()->sentence(3),
            'location' => fake()->streetAddress(),
            'starts_at' => now()->addDay()->setTime(20, 0),
            'ends_at' => now()->addDay()->setTime(23, 0),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Invite $invite) {
            $invite->invitees()->create(['user_id' => $invite->organizer_id, 'invite_status_id' => RsvpStatus::Accepted->status()->id]);
        });
    }

    public function by(User $organizer): static
    {
        return $this->state(['organizer_id' => $organizer->id]);
    }

    public function inviting(User $user, RsvpStatus $status = RsvpStatus::Pending): static
    {
        return $this->afterCreating(function (Invite $invite) use ($user, $status) {
            $invite->invitees()->create(['user_id' => $user->id, 'invite_status_id' => $status->status()->id]);
        });
    }

    public function happeningNow(): static
    {
        return $this->state(fn () => ['starts_at' => now()->subHour(), 'ends_at' => now()->addHours(2)]);
    }
}
