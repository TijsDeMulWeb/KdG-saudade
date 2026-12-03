<x-layouts::app :title="__('New group')">
    <flux:heading size="xl" level="1" class="font-display">{{ __('New group') }}</flux:heading>

    @if($friends->isEmpty())
        <flux:text class="mt-4">{{ __('You need a friend first: someone you follow who follows you back.') }}</flux:text>
        <flux:button class="mt-4" variant="primary" :href="route('people.search')" wire:navigate>{{ __('Find people') }}</flux:button>
    @else
        <form method="POST" action="{{ route('groups.store') }}" class="mt-6 flex flex-col gap-6">
            @csrf
            <x-group-form :friends="$friends" />
            <flux:button type="submit" variant="primary">{{ __('Create group') }}</flux:button>
        </form>
    @endif
</x-layouts::app>
