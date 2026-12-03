<x-layouts::app :title="__('Home')">
    <flux:heading size="xl" level="1" class="font-display">{{ __('Hi :name', ['name' => auth()->user()->name]) }}</flux:heading>

    <section class="mt-6">
        <div class="flex items-baseline justify-between gap-3">
            <flux:heading size="lg" level="2" class="font-display">{{ __('Your plans') }}</flux:heading>
            <flux:link :href="route('invites.index')" class="text-sm" wire:navigate>{{ __('All plans') }}</flux:link>
        </div>

        <ul class="mt-3 space-y-3">
            @forelse ($invites as $invite)
                <li><x-invite.card :invite="$invite" /></li>
            @empty
                <li><flux:text>{{ __('Nothing planned yet. Open a group to see suggestions.') }}</flux:text></li>
            @endforelse
        </ul>
    </section>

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

    @if ($events->isNotEmpty())
        <section class="mt-8">
            <flux:heading size="lg" level="2" class="font-display">{{ __('Coming up in town') }}</flux:heading>

            <ul class="mt-3 space-y-3">
                @foreach ($events as $event)
                    <li>
                        <x-event.card :event="$event" :href="route('venues.show', $event->venue)" show-venue />
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</x-layouts::app>
