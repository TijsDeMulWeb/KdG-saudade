<x-layouts::app :title="__('Groups')">
    <x-flash-status />

    <div class="flex items-center justify-between gap-4">
        <flux:heading size="xl" level="1" class="font-display">{{ __('Groups') }}</flux:heading>
        <flux:button variant="primary" icon="plus" :href="route('groups.create')" wire:navigate>{{ __('New group') }}</flux:button>
    </div>

    @if($groups->isEmpty())
        <flux:text class="mt-6">{{ __('No groups yet. Put a few friends in a group to see when you are all free.') }}</flux:text>
    @else
        <ul class="mt-6 flex flex-col gap-3">
            @foreach($groups as $group)
                <li>
                    <a href="{{ route('groups.show', $group) }}" class="flex items-center justify-between gap-4 rounded-2xl border border-brand-100 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-800" wire:navigate>
                        <div class="min-w-0">
                            <flux:heading class="truncate">{{ $group->name }}</flux:heading>
                            <flux:text>{{ trans_choice(':count person|:count people', $group->members->count()) }}</flux:text>
                        </div>
                        <flux:avatar.group>
                            @foreach($group->members->take(4) as $member)
                                <x-user-avatar :user="$member" size="sm" />
                            @endforeach
                        </flux:avatar.group>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</x-layouts::app>
