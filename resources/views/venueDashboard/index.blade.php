<x-layouts::app :title="__('Dashboard')">
    <flux:heading size="xl" level="1">{{ auth()->user()->name }}</flux:heading>
</x-layouts::app>
