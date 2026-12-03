<x-layouts::app :title="$invite->title">
    <x-flash-status />

    @if ($invite->isOn() && ! $invite->hasEnded())
        <x-coaster
            :id="$invite->id"
            :day="$invite->starts_at->format('l')"
            :time="$invite->starts_at->format('H:i')"
            :place="$invite->location"
            :count="$invite->acceptedCount()"
            :ring="$invite->group?->name ?? 'Same table, sooner'"
            class="mb-8"
        />
    @endif

    <flux:heading size="xl" level="1" class="font-display">{{ $invite->title }}</flux:heading>
    <flux:text class="mt-2">{{ $invite->periodLabel() }}</flux:text>

    @if ($invite->venue)
        <flux:text><flux:link :href="route('venues.show', $invite->venue)" wire:navigate>{{ $invite->location }}</flux:link>, {{ $invite->venue->address }}</flux:text>
    @else
        <flux:text>{{ $invite->location }}</flux:text>
    @endif

    <flux:text class="mt-1">
        {{ __('Planned by :name', ['name' => $invite->organizerName()]) }}
        @if ($invite->group)
            {{ __('for') }} <flux:link :href="route('groups.show', $invite->group)" wire:navigate>{{ $invite->group->name }}</flux:link>
        @endif
    </flux:text>

    @if ($invite->note)
        <p class="mt-4 whitespace-pre-line">{{ $invite->note }}</p>
    @endif

    <div class="mt-6">
        <livewire:invites.rsvp :invite="$invite" />
    </div>

    @can('viewAlbum', $invite)
        <x-album.gallery :invite="$invite" />
    @endcan

    @can('delete', $invite)
        <form method="POST" action="{{ route('invites.destroy', $invite) }}" class="mt-8" onsubmit="return confirm(@js(__('Cancel this plan? Everyone gets a message.')))">
            @csrf
            @method('DELETE')
            <flux:button type="submit" variant="ghost" icon="trash">{{ __('Cancel plan') }}</flux:button>
        </form>
    @endcan
</x-layouts::app>
