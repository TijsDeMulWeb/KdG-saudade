@props([
    'person',
])

<li {{ $attributes->class('flex flex-wrap items-center gap-3 card p-3') }}>
    <a href="{{ route('people.show', $person->username) }}" class="flex min-w-0 flex-1 items-center gap-3" wire:navigate>
        <x-user-avatar :user="$person" />

        <div class="min-w-0">
            <flux:heading class="truncate">{{ $person->name }}</flux:heading>
            <flux:text class="truncate">{{ '@'.$person->username }}</flux:text>
        </div>
    </a>

    <div class="flex items-center gap-2">
        {{ $slot }}
    </div>
</li>
