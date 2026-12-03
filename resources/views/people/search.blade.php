<x-layouts::app :title="__('Search')">
    <x-flash-status />

    <flux:heading size="xl" level="1" class="mb-6 font-display">{{ __('Search') }}</flux:heading>

    <livewire:people.search />

    <section class="mt-10">
        <flux:heading level="2">{{ __('Your invite link') }}</flux:heading>
        <flux:text class="mt-1">{{ __('It opens your profile, where people can follow you.') }}</flux:text>
        <flux:input class="mt-3" :value="route('people.show', auth()->user()->username)" readonly copyable :aria-label="__('Your invite link')" />
    </section>
</x-layouts::app>
