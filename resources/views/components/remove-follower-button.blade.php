@props([
    'person',
])

<form method="POST" action="{{ route('follows.destroy', $person->followOfViewer()) }}">
    @csrf
    @method('DELETE')
    <flux:button type="submit" size="sm" variant="ghost" icon="x-mark" :aria-label="__('Remove :name as follower', ['name' => $person->name])" />
</form>
