@props([
    'follow',
    'person',
])

<x-person-row :person="$person">
    <form method="POST" action="{{ route('followRequests.update', $follow) }}">
        @csrf
        @method('PATCH')
        <flux:button type="submit" size="sm" variant="primary">{{ __('Accept') }}</flux:button>
    </form>
    <form method="POST" action="{{ route('follows.destroy', $follow) }}">
        @csrf
        @method('DELETE')
        <flux:button type="submit" size="sm">{{ __('Decline') }}</flux:button>
    </form>
</x-person-row>
