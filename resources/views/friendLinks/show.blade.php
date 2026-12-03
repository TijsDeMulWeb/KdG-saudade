<x-layouts::app :title="__('Invite')">
    <div class="flex flex-col items-center gap-4 pt-8 text-center">
        <flux:avatar size="xl" :name="$inviter->name" :initials="$inviter->initials()" />

        @if($alreadyFriends)
            <flux:heading size="xl" level="1" class="font-display">{{ __('You and :name are already friends.', ['name' => $inviter->name]) }}</flux:heading>
            <flux:button variant="primary" :href="route('friends.index')" wire:navigate>{{ __('See your friends') }}</flux:button>
        @else
            <flux:heading size="xl" level="1" class="font-display">{{ __(':name invited you', ['name' => $inviter->name]) }}</flux:heading>
            <flux:text>{{ __('Become friends to find a moment to meet.') }}</flux:text>

            <form method="POST" action="{{ route('friendLinks.store', $inviter->friend_code) }}">
                @csrf
                <flux:button type="submit" variant="primary">{{ __('Add :name', ['name' => $inviter->name]) }}</flux:button>
            </form>
        @endif
    </div>
</x-layouts::app>
