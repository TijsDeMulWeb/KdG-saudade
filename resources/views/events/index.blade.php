<x-layouts::app :title="__('Events')">
    <x-flash-status />

    <div class="flex flex-wrap items-center justify-between gap-4">
        <flux:heading size="xl" level="1" class="font-display">{{ __('Events') }}</flux:heading>
        <flux:button variant="primary" :href="route('events.create')" icon="plus" wire:navigate>{{ __('New event') }}</flux:button>
    </div>

    <section class="mt-6">
        <flux:heading size="lg" level="2" class="font-display">{{ __('Upcoming') }}</flux:heading>

        <ul class="mt-3 grid gap-3 lg:grid-cols-2">
            @forelse ($upcoming as $event)
                <li>
                    <x-event.card :event="$event" :href="route('events.edit', $event)" />
                </li>
            @empty
                <li><flux:text>{{ __('No events planned yet.') }}</flux:text></li>
            @endforelse
        </ul>
    </section>

    @if ($past->isNotEmpty())
        <section class="mt-8">
            <flux:heading size="lg" level="2" class="font-display">{{ __('Past') }}</flux:heading>

            <ul class="mt-3 grid gap-3 opacity-70 lg:grid-cols-2">
                @foreach ($past as $event)
                    <li>
                        <x-event.card :event="$event" :href="route('events.edit', $event)" />
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</x-layouts::app>
