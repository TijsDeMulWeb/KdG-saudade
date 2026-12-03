@props([
    'person',
    'friendship' => null,
])

@if(! $friendship)
    <form method="POST" action="{{ route('friendRequests.store', $person) }}">
        @csrf
        <flux:button type="submit" size="sm" variant="primary">{{ __('Add') }}</flux:button>
    </form>
@elseif(! $friendship->isPending())
    <flux:badge icon="check">{{ __('Friends') }}</flux:badge>
@elseif($friendship->addressee_id === auth()->id())
    <form method="POST" action="{{ route('friendRequests.update', $friendship) }}">
        @csrf
        @method('PATCH')
        <flux:button type="submit" size="sm" variant="primary">{{ __('Accept') }}</flux:button>
    </form>
@else
    <flux:badge icon="clock">{{ __('Request sent') }}</flux:badge>
@endif
