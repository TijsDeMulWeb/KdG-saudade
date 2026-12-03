<x-layouts::app :title="__('Home')">
    <flux:heading size="xl" level="1" class="font-display">{{ __('Hi :name', ['name' => auth()->user()->name]) }}</flux:heading>
    <flux:text class="mt-2">{{ __('Your plans with friends will show up here.') }}</flux:text>
</x-layouts::app>
