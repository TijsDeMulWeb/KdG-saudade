<x-layouts::app :title="__('Set up your venue')">
    <flux:heading size="xl" level="1" class="font-display">{{ __('Set up your venue') }}</flux:heading>
    <flux:text class="mt-1">{{ __('This is what groups see when we suggest you.') }}</flux:text>

    <form method="POST" action="{{ route('venues.store') }}" class="mt-6 max-w-2xl space-y-5">
        @csrf
        <x-venue.form :venue="$venue" :categories="$categories" />
        <flux:button type="submit" variant="primary">{{ __('Create venue') }}</flux:button>
    </form>
</x-layouts::app>
