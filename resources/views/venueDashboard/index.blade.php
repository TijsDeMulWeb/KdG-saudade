<x-layouts::app :title="__('Dashboard')">
    <flux:heading size="xl" level="1" class="font-display">{{ auth()->user()->name }}</flux:heading>
    <flux:text class="mt-2">{{ __('Your events and their results will show up here.') }}</flux:text>
</x-layouts::app>
