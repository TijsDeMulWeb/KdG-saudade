<x-layouts::app :title="__('Dashboard')">
    <x-flash-status />

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <flux:heading size="xl" level="1" class="font-display">{{ $venue->name }}</flux:heading>
            <flux:text class="mt-1">{{ __(':plan plan, :count upcoming events', ['plan' => $venue->plan->name, 'count' => $upcomingCount]) }}</flux:text>
        </div>

        <div class="flex gap-2">
            <flux:button :href="route('venues.show', $venue)" icon="eye" wire:navigate>{{ __('Public page') }}</flux:button>
            <flux:button variant="primary" :href="route('events.create')" icon="plus" wire:navigate>{{ __('New event') }}</flux:button>
        </div>
    </div>

    <livewire:venue.statistics />

    <section class="mt-8">
        <flux:heading size="lg" level="2" class="font-display">{{ __('Next up') }}</flux:heading>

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
</x-layouts::app>
