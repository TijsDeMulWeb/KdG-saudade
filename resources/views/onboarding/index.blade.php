<x-layouts::app :title="__('Welcome')">
    <flux:heading size="xl" level="1" class="font-display">{{ __('What do you like?') }}</flux:heading>
    <flux:text class="mt-1">{{ __('A few swipes so we can suggest plans you will enjoy. Right is yes, left is no.') }}</flux:text>

    <div class="mt-4">
        <livewire:ideas.deck :onboarding="true" />
    </div>
</x-layouts::app>
