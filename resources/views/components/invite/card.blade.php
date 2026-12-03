@props(['invite'])

<a href="{{ route('invites.show', $invite) }}" class="card flex items-stretch gap-3 p-3" wire:navigate>
    <span class="flex w-14 shrink-0 flex-col items-center justify-center border-r-2 border-dashed border-zinc-300 pr-3 text-brand-800 dark:border-zinc-600 dark:text-pulp">
        <span class="text-sm font-semibold">{{ $invite->starts_at->translatedFormat('D') }}</span>
        <span class="font-display text-2xl leading-none">{{ $invite->starts_at->format('j') }}</span>
        <span class="text-sm">{{ $invite->starts_at->translatedFormat('M') }}</span>
    </span>

    <span class="min-w-0 flex-1">
        <span class="block text-lg leading-snug font-bold">{{ $invite->title }}</span>
        <span class="block text-sm text-zinc-500 dark:text-zinc-400">{{ $invite->periodLabel() }}</span>
        <span class="block text-sm text-zinc-500 dark:text-zinc-400">{{ $invite->location }}</span>
    </span>

    <span class="flex shrink-0 flex-col items-end justify-between gap-2">
        @if ($invite->inviteeFor(auth()->user())?->rsvp() === App\Enums\RsvpStatus::Pending && ! $invite->hasEnded())
            <span class="stamp">{{ __('Reply') }}</span>
        @else
            <span></span>
        @endif

        <x-tally :count="$invite->acceptedCount()" class="ink-hand" />
    </span>
</a>
