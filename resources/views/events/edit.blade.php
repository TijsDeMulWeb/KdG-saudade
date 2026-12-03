<x-layouts::app :title="__('Edit event')">
    <flux:heading size="xl" level="1" class="font-display">{{ __('Edit event') }}</flux:heading>

    <form method="POST" action="{{ route('events.update', $event) }}" class="mt-6 max-w-2xl space-y-5">
        @csrf
        @method('PUT')
        <x-event.form :event="$event" :venue="$venue" :categories="$categories" />
        <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
    </form>

    <form method="POST" action="{{ route('events.destroy', $event) }}" class="mt-8" onsubmit="return confirm(@js(__('Delete this event?')))">
        @csrf
        @method('DELETE')
        <flux:button type="submit" variant="danger" icon="trash">{{ __('Delete event') }}</flux:button>
    </form>
</x-layouts::app>
