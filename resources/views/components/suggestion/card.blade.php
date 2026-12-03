@props(['suggestion'])

<a href="{{ route('venues.show', $suggestion->venue) }}" class="block rounded-2xl border bg-white p-4 dark:border-zinc-700 dark:bg-zinc-800" data-test="suggestion" wire:navigate>
    <span class="flex gap-3">
        <flux:icon :name="$suggestion->category->icon" class="size-8 shrink-0 text-accent" />

        <span class="min-w-0">
            <span class="block font-medium">{{ $suggestion->title() }}</span>
            @if ($suggestion->event)
                <span class="block text-sm">{{ $suggestion->venue->name }}</span>
            @endif
            <span class="block text-sm text-zinc-500">{{ $suggestion->when() }}@if ($suggestion->event), {{ $suggestion->event->priceLabel() }}@endif</span>
        </span>
    </span>

    <span class="mt-3 flex flex-wrap gap-1.5 text-xs">
        <span class="sr-only">{{ __('Why this suggestion:') }}</span>
        @foreach ($suggestion->reasons() as $reason)
            <span @class([
                'rounded-full px-2.5 py-1',
                'bg-amber-100 text-amber-900' => $suggestion->promoted && $loop->last,
                'bg-brand-100 text-brand-900' => ! ($suggestion->promoted && $loop->last),
            ])>{{ $reason }}</span>
        @endforeach
    </span>

    @if ($suggestion->event?->visibleGroupOffer())
        <span class="mt-2 block text-sm font-medium">{{ $suggestion->event->visibleGroupOffer() }}</span>
    @endif
</a>
