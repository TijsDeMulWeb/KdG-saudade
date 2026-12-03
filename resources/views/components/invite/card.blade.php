@props(['invite'])

<a href="{{ route('invites.show', $invite) }}" class="block rounded-2xl border bg-white p-4 dark:border-zinc-700 dark:bg-zinc-800" wire:navigate>
    <span class="flex items-start justify-between gap-3">
        <span class="min-w-0">
            <span class="block font-medium">{{ $invite->title }}</span>
            <span class="block text-sm text-zinc-500">{{ $invite->periodLabel() }}</span>
            <span class="block text-sm text-zinc-500">{{ $invite->location }}</span>
        </span>

        @if ($invite->inviteeFor(auth()->user())?->rsvp() === App\Enums\RsvpStatus::Pending && ! $invite->hasEnded())
            <flux:badge color="amber" class="shrink-0">{{ __('Reply') }}</flux:badge>
        @endif
    </span>
</a>
