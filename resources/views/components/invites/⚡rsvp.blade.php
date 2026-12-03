<?php

use App\Actions\Invites\CheckInAction;
use App\Actions\Invites\RespondToInviteAction;
use App\Enums\RsvpStatus;
use App\Models\Invite;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component {
    #[Locked]
    public Invite $invite;

    public function accept(RespondToInviteAction $respond): void
    {
        $this->respond($respond, RsvpStatus::Accepted);
    }

    public function decline(RespondToInviteAction $respond): void
    {
        $this->respond($respond, RsvpStatus::Declined);
    }

    public function checkIn(CheckInAction $checkIn): void
    {
        $this->authorize('checkIn', $this->invite);

        $checkIn->execute($this->invite, auth()->user());

        unset($this->invitees, $this->answer);
    }

    #[Computed]
    public function invitees(): Collection
    {
        return $this->invite->invitees()->with(['user', 'status'])->orderBy('invite_status_id')->get();
    }

    #[Computed]
    public function answer(): ?RsvpStatus
    {
        return $this->invite->inviteeFor(auth()->user())?->rsvp();
    }

    protected function respond(RespondToInviteAction $respond, RsvpStatus $answer): void
    {
        $this->authorize('respond', $this->invite);

        $respond->execute($this->invite, auth()->user(), $answer);

        unset($this->invitees, $this->answer);
    }
};
?>

<div>
    @can('respond', $invite)
        <div class="grid grid-cols-2 gap-3">
            <flux:button wire:click="accept" icon="check" :variant="$this->answer === App\Enums\RsvpStatus::Accepted ? 'primary' : 'outline'" aria-pressed="{{ $this->answer === App\Enums\RsvpStatus::Accepted ? 'true' : 'false' }}">
                {{ __('I\'m in') }}
            </flux:button>
            <flux:button wire:click="decline" icon="x-mark" :variant="$this->answer === App\Enums\RsvpStatus::Declined ? 'primary' : 'outline'" aria-pressed="{{ $this->answer === App\Enums\RsvpStatus::Declined ? 'true' : 'false' }}">
                {{ __('Can\'t make it') }}
            </flux:button>
        </div>
    @endcan

    @can('checkIn', $invite)
        <flux:button wire:click="checkIn" variant="primary" icon="map-pin" class="mt-3 w-full">{{ __('Check in') }}</flux:button>
    @endcan

    <flux:heading size="lg" level="2" class="mt-6 font-display">
        {{ __(':count coming', ['count' => $this->invitees->filter(fn ($invitee) => $invitee->rsvp() === App\Enums\RsvpStatus::Accepted)->count()]) }}
    </flux:heading>

    <ul class="mt-3 space-y-2">
        @foreach ($this->invitees as $invitee)
            <li wire:key="invitee-{{ $invitee->id }}" class="flex items-center gap-3">
                <x-user-avatar :user="$invitee->user" />
                <span class="flex-1">{{ $invitee->user->is(auth()->user()) ? __('You') : $invitee->user->name }}</span>
                @if ($invitee->checked_in_at)
                    <flux:icon.map-pin variant="mini" class="text-accent" />
                    <span class="sr-only">{{ __('Checked in') }}</span>
                @endif
                <flux:badge :color="match ($invitee->rsvp()) { App\Enums\RsvpStatus::Accepted => 'green', App\Enums\RsvpStatus::Declined => 'red', default => 'zinc' }">
                    {{ $invitee->rsvp()->label() }}
                </flux:badge>
            </li>
        @endforeach
    </ul>
</div>
