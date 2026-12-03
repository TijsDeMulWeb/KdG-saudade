<x-layouts::app title="Viltje">
    <x-flash-status />

    <flux:link :href="route('groups.show', $game->group)" class="text-sm" wire:navigate>{{ $game->group->name }}</flux:link>
    <flux:heading size="xl" level="1" class="font-display">Viltje</flux:heading>

    <livewire:games.table :game="$game" />
</x-layouts::app>
