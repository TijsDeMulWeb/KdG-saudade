<x-layouts::app :title="__('Home')">
    <flux:heading size="xl" level="1" class="font-display">{{ __('Hi :name', ['name' => auth()->user()->name]) }}</flux:heading>
    <flux:text class="mt-2">{{ __('Your plans with friends will show up here.') }}</flux:text>

    <a href="{{ route('ideas.index') }}" class="mt-6 flex items-center gap-3 rounded-2xl border bg-white p-4 dark:border-zinc-700 dark:bg-zinc-800" wire:navigate>
        <flux:icon.sparkles class="size-8 text-accent" />
        <span>
            <span class="block font-medium">{{ __('Ideas') }}</span>
            <span class="block text-sm text-zinc-500">{{ __('Swipe to tell us what you like doing.') }}</span>
        </span>
    </a>

    <a href="{{ route('availability.index') }}" class="mt-3 flex items-center gap-3 rounded-2xl border bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900" wire:navigate>
        <flux:icon.calendar-days class="size-8 text-accent" />
        <span>
            <span class="block font-medium">{{ __('Availability') }}</span>
            <span class="block text-sm text-zinc-500">{{ __('Link your calendar or set when you are free.') }}</span>
        </span>
    </a>
</x-layouts::app>
