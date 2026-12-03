@props(['event', 'href', 'showVenue' => false])

<a href="{{ $href }}" class="card block p-4" wire:navigate>
    <span class="block text-sm font-semibold text-signal dark:text-[#ff9d8f]">{{ __($event->category->name) }}</span>
    <span class="mt-0.5 block text-lg leading-snug font-bold">{{ $event->title }}</span>
    @if ($showVenue)
        <span class="block font-semibold">{{ $event->venue->name }}</span>
    @endif
    <span class="block text-sm text-zinc-500 dark:text-zinc-400">{{ $event->periodLabel() }}</span>
    <span class="block text-sm text-zinc-500 dark:text-zinc-400">{{ $event->priceLabel() }}, {{ __(':count places', ['count' => $event->capacity]) }}</span>
    @if ($event->visibleGroupOffer())
        <span class="mt-2 block font-bold text-ballpoint dark:text-[#b9c8ff]">{{ $event->visibleGroupOffer() }}</span>
    @endif
</a>
