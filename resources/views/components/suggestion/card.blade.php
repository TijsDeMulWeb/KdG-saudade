@props(['suggestion', 'group'])

<div class="card p-4" data-test="suggestion">
    <a href="{{ route('venues.show', $suggestion->venue) }}" class="block" wire:navigate>
        <span class="flex items-start justify-between gap-3">
            <span class="text-sm font-semibold text-signal dark:text-[#ff9d8f]">{{ __($suggestion->category->name) }}</span>
            @if ($suggestion->promoted)
                <span class="stamp" aria-hidden="true">{{ __('Promoted') }}</span>
            @endif
        </span>

        <span class="mt-1 block font-display text-xl leading-tight">{{ $suggestion->title() }}</span>
        @if ($suggestion->event)
            <span class="block font-semibold">{{ $suggestion->venue->name }}</span>
        @endif
        <span class="block text-zinc-500 dark:text-zinc-400">{{ $suggestion->when() }}@if ($suggestion->event), {{ $suggestion->event->priceLabel() }}@endif</span>

        <span class="mt-3 block border-t-2 border-dashed border-zinc-300 pt-2 text-sm dark:border-zinc-600">
            <span class="sr-only">{{ __('Why this suggestion:') }}</span>
            @foreach ($suggestion->reasons() as $reason)
                <span @class(['block', 'sr-only' => $suggestion->promoted && $loop->last])>{{ Str::ucfirst($reason) }}</span>
            @endforeach
        </span>

        @if ($suggestion->event?->visibleGroupOffer())
            <span class="mt-2 block font-bold text-ballpoint dark:text-[#b9c8ff]">{{ $suggestion->event->visibleGroupOffer() }}</span>
        @endif
    </a>

    <form method="POST" action="{{ route('suggestionInvites.store', $group) }}" class="mt-3">
        @csrf
        <input type="hidden" name="key" value="{{ $suggestion->key() }}">
        <flux:button type="submit" variant="primary" class="w-full">
            {{ trans_choice('Invite :count free friend|Invite :count free friends', $suggestion->freeMembers->count() - 1) }}
        </flux:button>
    </form>
</div>
