<x-layouts::app :title="__('Ideas')">
    <flux:heading size="xl" level="1" class="font-display">{{ __('Ideas') }}</flux:heading>
    <flux:text class="mt-1">{{ __('Swipe right on what you would do with friends, left on what you would skip.') }}</flux:text>

    <div class="mt-4">
        <livewire:ideas.deck />
    </div>
</x-layouts::app>
