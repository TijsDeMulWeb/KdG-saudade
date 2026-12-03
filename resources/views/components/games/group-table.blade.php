@props(['group', 'game' => null])

<section {{ $attributes }}>
    <flux:heading size="lg" level="2" class="font-display">Viltje</flux:heading>
    <flux:text class="mt-1 text-sm">{{ __('A card game for when you are together. Only this group, within :meters m.', ['meters' => App\Models\Game::$reachInMeters]) }}</flux:text>

    @error('location')
        <flux:text class="mt-2 text-sm !text-signal" role="alert">{{ $message }}</flux:text>
    @enderror

    <div class="mt-3">
        @if ($game === null)
            <x-games.location-form :action="route('games.store', $group)" :label="__('Open a table')" icon="rectangle-stack" />
        @elsecan('view', $game)
            <flux:button variant="primary" icon="rectangle-stack" :href="route('games.show', $game)" class="w-full">{{ __('Back to the table') }}</flux:button>
        @elsecan('join', $game)
            <x-games.location-form :action="route('games.join', $game)" :label="__('Join :name\'s table', ['name' => $game->host->name])" />
        @else
            <flux:text>{{ __(':name\'s table is already playing or full.', ['name' => $game->host->name]) }}</flux:text>
        @endif
    </div>
</section>
