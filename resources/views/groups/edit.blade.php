<x-layouts::app :title="__('Edit group')">
    <flux:heading size="xl" level="1" class="font-display">{{ __('Edit group') }}</flux:heading>

    <form method="POST" action="{{ route('groups.update', $group) }}" class="mt-6 flex flex-col gap-6">
        @csrf
        @method('PUT')
        <x-group-form :friends="$friends" :name="$group->name" :selected="$memberIds" />
        <flux:button type="submit" variant="primary">{{ __('Save group') }}</flux:button>
    </form>

    <flux:modal.trigger name="delete-group">
        <flux:button variant="ghost" icon="trash" class="mt-8">{{ __('Delete group') }}</flux:button>
    </flux:modal.trigger>

    <flux:modal name="delete-group" class="max-w-sm">
        <flux:heading size="lg">{{ __('Delete :name?', ['name' => $group->name]) }}</flux:heading>
        <flux:text class="mt-2">{{ __('This removes the group for everyone in it.') }}</flux:text>

        <form method="POST" action="{{ route('groups.destroy', $group) }}" class="mt-6 flex justify-end gap-2">
            @csrf
            @method('DELETE')
            <flux:modal.close>
                <flux:button>{{ __('Cancel') }}</flux:button>
            </flux:modal.close>
            <flux:button type="submit" variant="danger">{{ __('Delete group') }}</flux:button>
        </form>
    </flux:modal>
</x-layouts::app>
