<x-layouts::app :title="$group->name">
    <x-flash-status />

    <div class="flex items-center justify-between gap-4">
        <flux:heading size="xl" level="1" class="min-w-0 truncate font-display">{{ $group->name }}</flux:heading>

        @can('update', $group)
            <flux:button icon="pencil-square" :href="route('groups.edit', $group)" wire:navigate>{{ __('Edit') }}</flux:button>
        @endcan
    </div>

    <ul class="mt-4 flex flex-wrap gap-3">
        @foreach($members as $member)
            <li>
                <a href="{{ route('people.show', $member->username) }}" class="flex w-16 flex-col items-center gap-1 text-center text-xs" wire:navigate>
                    <x-user-avatar :user="$member" size="lg" />
                    <span class="w-full truncate">{{ $member->is(auth()->user()) ? __('You') : Str::before($member->name, ' ') }}</span>
                </a>
            </li>
        @endforeach
    </ul>

    <x-games.group-table :group="$group" :game="$game" class="mt-8" />

    <section class="mt-8">
        <div class="flex items-center justify-between gap-3">
            <flux:heading size="lg" level="2" class="font-display">{{ __('Plans') }}</flux:heading>
            <flux:button size="sm" icon="plus" :href="route('invites.create', $group)" wire:navigate>{{ __('Own plan') }}</flux:button>
        </div>

        <ul class="mt-3 space-y-3">
            @forelse ($invites as $invite)
                <li><x-invite.card :invite="$invite" /></li>
            @empty
                <li><flux:text>{{ __('No plans yet.') }}</flux:text></li>
            @endforelse
        </ul>
    </section>

    <section class="mt-8">
        <flux:heading size="lg" level="2" class="font-display">{{ __('Suggested for you') }}</flux:heading>

        @cannot('hidePromotions', App\Models\User::class)
            <flux:text class="mt-1 text-sm">{{ __('Promoted means the venue pays to rank higher.') }}</flux:text>
        @endcannot

        @if (auth()->user()->homeArea() === null)
            <flux:text class="mt-1 text-sm">
                <flux:link :href="route('homeArea.edit')" wire:navigate>{{ __('Set your home area') }}</flux:link>
                {{ __('to get places closer by.') }}
            </flux:text>
        @endif

        <ol class="mt-3 space-y-3">
            @forelse ($suggestions as $suggestion)
                <li>
                    <x-suggestion.card :suggestion="$suggestion" :group="$group" />
                </li>
            @empty
                <li><flux:text>{{ __('No plan fits yet. Check that you marked some free time.') }}</flux:text></li>
            @endforelse
        </ol>
    </section>

    <div class="mt-8">
        <livewire:availability.group-grid :group="$group" />
    </div>

    @can('leave', $group)
        <form method="POST" action="{{ route('groupMemberships.destroy', $group) }}" class="mt-8">
            @csrf
            @method('DELETE')
            <flux:button type="submit" variant="ghost" icon="arrow-right-start-on-rectangle">{{ __('Leave group') }}</flux:button>
        </form>
    @endcan
</x-layouts::app>
