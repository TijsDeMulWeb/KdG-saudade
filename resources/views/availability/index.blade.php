<x-layouts::app :title="__('Availability')">
    <x-flash-status />

    <flux:heading size="xl" level="1" class="font-display">{{ __('Availability') }}</flux:heading>

    <section class="mt-4 rounded-2xl border bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:heading level="2">{{ __('Your calendar') }}</flux:heading>

        @if ($user->hasCalendarFeed())
            <flux:text class="mt-1">
                @if ($user->ics_synced_at)
                    {{ __('Linked. Last synced :time.', ['time' => $user->ics_synced_at->diffForHumans()]) }}
                @else
                    {{ __('Linked, but not synced yet.') }}
                @endif
            </flux:text>

            @if ($user->ics_error)
                <flux:text class="mt-1 text-rose-700 dark:text-rose-300">{{ $user->ics_error }}</flux:text>
            @endif

            <div class="mt-3 flex gap-2">
                <form method="POST" action="{{ route('calendarFeeds.refresh') }}">
                    @csrf
                    <flux:button type="submit" size="sm" icon="arrow-path">{{ __('Refresh') }}</flux:button>
                </form>

                <form method="POST" action="{{ route('calendarFeeds.destroy') }}">
                    @csrf
                    @method('DELETE')
                    <flux:button type="submit" size="sm" variant="ghost">{{ __('Remove') }}</flux:button>
                </form>
            </div>
        @else
            <flux:text class="mt-1">{{ __('Paste the secret iCal (ICS) link of your calendar. We only store when you are busy, never what you are doing.') }}</flux:text>

            <form method="POST" action="{{ route('calendarFeeds.update') }}" class="mt-3 space-y-3">
                @csrf
                @method('PUT')
                <flux:input name="ics_url" :label="__('Calendar link')" :value="old('ics_url')" placeholder="https://" required />
                <flux:button type="submit" variant="primary" icon="link">{{ __('Link calendar') }}</flux:button>
            </form>
        @endif
    </section>

    <section class="mt-6">
        <flux:heading level="2">{{ __('Next 14 days') }}</flux:heading>
        <flux:text class="mt-1 text-sm">{{ __('Tap a slot to set it yourself: busy, maybe, free, then back to your calendar. Outlined slots are set by you.') }}</flux:text>

        <div class="mt-3">
            <livewire:availability.grid />
        </div>
    </section>
</x-layouts::app>
