@props([
    'person',
])

<li class="flex flex-wrap items-center gap-3 rounded-2xl border border-brand-100 bg-white p-3 dark:border-zinc-700 dark:bg-zinc-800">
    <flux:avatar :name="$person->name" :initials="$person->initials()" />

    <div class="min-w-0 flex-1">
        <flux:heading class="truncate">{{ $person->name }}</flux:heading>
        <flux:text class="truncate">{{ '@'.$person->username }}</flux:text>
    </div>

    <div class="flex items-center gap-2">
        {{ $slot }}
    </div>
</li>
