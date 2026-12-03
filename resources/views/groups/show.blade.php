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
