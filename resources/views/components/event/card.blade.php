@props(['event', 'href', 'showVenue' => false])

<a href="{{ $href }}" class="flex gap-3 rounded-2xl border bg-white p-4 dark:border-zinc-700 dark:bg-zinc-800" wire:navigate>
    <flux:icon :name="$event->category->icon" class="size-8 shrink-0 text-accent" />

    <span class="min-w-0">
        <span class="block font-medium">{{ $event->title }}</span>
        @if ($showVenue)
            <span class="block text-sm">{{ $event->venue->name }}</span>
        @endif
        <span class="block text-sm text-zinc-500">{{ $event->periodLabel() }}</span>
        <span class="block text-sm text-zinc-500">{{ $event->priceLabel() }}, {{ __(':count places', ['count' => $event->capacity]) }}</span>
        @if ($event->visibleGroupOffer())
            <span class="mt-1 inline-block rounded-full bg-amber-100 px-3 py-0.5 text-sm text-amber-900">{{ $event->visibleGroupOffer() }}</span>
        @endif
    </span>
</a>
