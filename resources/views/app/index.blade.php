<x-layouts::app :title="__('Home')">
    <flux:heading size="xl" level="1">{{ __('Hi :name', ['name' => auth()->user()->name]) }}</flux:heading>
</x-layouts::app>
