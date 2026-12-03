<x-layouts::app :title="__('Friends')">
    <x-flash-status />

    <div class="flex items-center justify-between gap-4">
        <flux:heading size="xl" level="1" class="font-display">{{ __('Friends') }}</flux:heading>
        <flux:button variant="primary" icon="user-plus" :href="route('friendRequests.create')" wire:navigate>
            {{ __('Add friend') }}
        </flux:button>
    </div>

    @if($incomingRequests->isNotEmpty())
        <section class="mt-6">
            <flux:heading level="2">{{ __('Requests for you') }}</flux:heading>
            <ul class="mt-2 flex flex-col gap-2">
                @foreach($incomingRequests as $friendship)
                    <x-person-row :person="$friendship->requester">
                        <form method="POST" action="{{ route('friendRequests.update', $friendship) }}">
                            @csrf
                            @method('PATCH')
                            <flux:button type="submit" size="sm" variant="primary">{{ __('Accept') }}</flux:button>
                        </form>
                        <form method="POST" action="{{ route('friendRequests.destroy', $friendship) }}">
                            @csrf
                            @method('DELETE')
                            <flux:button type="submit" size="sm">{{ __('Decline') }}</flux:button>
                        </form>
                    </x-person-row>
                @endforeach
            </ul>
        </section>
    @endif

    <section class="mt-6">
        <flux:heading level="2">{{ __('Your friends') }}</flux:heading>

        @if($friends->isEmpty())
            <flux:text class="mt-2">{{ __('No friends yet. Add someone by username or send them your invite link.') }}</flux:text>
        @else
            <ul class="mt-2 flex flex-col gap-2">
                @foreach($friends as $friend)
                    <x-person-row :person="$friend">
                        <flux:modal.trigger name="remove-friend-{{ $friend->id }}">
                            <flux:button size="sm" variant="ghost" icon="user-minus" :aria-label="__('Remove :name', ['name' => $friend->name])" />
                        </flux:modal.trigger>

                        <flux:modal name="remove-friend-{{ $friend->id }}" class="max-w-sm">
                            <flux:heading size="lg">{{ __('Remove :name?', ['name' => $friend->name]) }}</flux:heading>
                            <flux:text class="mt-2">{{ __('You will no longer see each other in your friends list.') }}</flux:text>

                            <form method="POST" action="{{ route('friends.destroy', $friend) }}" class="mt-6 flex justify-end gap-2">
                                @csrf
                                @method('DELETE')
                                <flux:modal.close>
                                    <flux:button>{{ __('Cancel') }}</flux:button>
                                </flux:modal.close>
                                <flux:button type="submit" variant="danger">{{ __('Remove friend') }}</flux:button>
                            </form>
                        </flux:modal>
                    </x-person-row>
                @endforeach
            </ul>
        @endif
    </section>

    @if($outgoingRequests->isNotEmpty())
        <section class="mt-6">
            <flux:heading level="2">{{ __('Waiting for a reply') }}</flux:heading>
            <ul class="mt-2 flex flex-col gap-2">
                @foreach($outgoingRequests as $friendship)
                    <x-person-row :person="$friendship->addressee">
                        <form method="POST" action="{{ route('friendRequests.destroy', $friendship) }}">
                            @csrf
                            @method('DELETE')
                            <flux:button type="submit" size="sm">{{ __('Cancel request') }}</flux:button>
                        </form>
                    </x-person-row>
                @endforeach
            </ul>
        </section>
    @endif
</x-layouts::app>
