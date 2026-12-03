<x-layouts::app :title="__('Map')">
    <flux:heading size="xl" level="1" class="font-display">{{ __('Discover') }}</flux:heading>

    <div class="mt-4">
        <livewire:map.discover />
    </div>
</x-layouts::app>
