<x-layouts::app :title="$person->name">
    <x-flash-status />

    <div class="flex flex-col items-center gap-3 pt-6 text-center">
        <flux:avatar size="xl" :name="$person->name" :initials="$person->initials()" />

        <div>
            <flux:heading size="xl" level="1" class="font-display">{{ $person->name }}</flux:heading>
            <flux:text>{{ '@'.$person->username }}</flux:text>
        </div>

        @if($person->is(auth()->user()))
            <flux:button :href="route('profile.edit')" wire:navigate>{{ __('Edit profile') }}</flux:button>
        @else
            @if($person->followByViewer()?->isPending() === false && $person->followOfViewer()?->isPending() === false)
                <flux:badge icon="check">{{ __('Friends') }}</flux:badge>
            @elseif($person->followOfViewer()?->isPending() === false)
                <flux:badge>{{ __('Follows you') }}</flux:badge>
            @endif

            @if($person->followOfViewer()?->isPending())
                <ul class="w-full text-start">
                    <x-follow-request-row :follow="$person->followOfViewer()" :person="$person" />
                </ul>
            @endif

            <x-follow-button :person="$person" />

            @if($person->is_private && ! $person->followByViewer())
                <flux:text>{{ __('This account is private. :name approves who follows.', ['name' => $person->name]) }}</flux:text>
            @endif
        @endif
    </div>
</x-layouts::app>
