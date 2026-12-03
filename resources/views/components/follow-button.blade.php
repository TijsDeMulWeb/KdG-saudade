@props([
    'person',
])

@if(! $person->followByViewer())
    <form method="POST" action="{{ route('follows.store', $person) }}">
        @csrf
        <flux:button type="submit" size="sm" variant="primary">
            {{ $person->followOfViewer()?->isPending() === false ? __('Follow back') : __('Follow') }}
        </flux:button>
    </form>
@else
    <form method="POST" action="{{ route('follows.destroy', $person->followByViewer()) }}">
        @csrf
        @method('DELETE')
        <flux:button type="submit" size="sm">
            {{ $person->followByViewer()->isPending() ? __('Cancel request') : __('Unfollow') }}
        </flux:button>
    </form>
@endif
