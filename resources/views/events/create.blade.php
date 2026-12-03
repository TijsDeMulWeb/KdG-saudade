<x-layouts::app :title="__('New event')">
    <flux:heading size="xl" level="1" class="font-display">{{ __('New event') }}</flux:heading>

    <form method="POST" action="{{ route('events.store') }}" class="mt-6 max-w-2xl space-y-5">
        @csrf
        <x-event.form :event="$event" :venue="$venue" :categories="$categories" />
        <flux:button type="submit" variant="primary">{{ __('Publish event') }}</flux:button>
    </form>
</x-layouts::app>
