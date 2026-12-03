<x-layouts::app :title="__('Home')">
    <flux:heading size="xl" level="1" class="font-display text-3xl!">{{ __('Hi :name', ['name' => Str::before(auth()->user()->name, ' ')]) }}</flux:heading>

    @if ($table)
        <section class="mt-5 text-center" aria-labelledby="table-heading">
            <h2 id="table-heading" class="text-lg font-bold">{{ $table->isHappening() ? __('Happening now') : __('Next one is on') }}</h2>

            <a href="{{ route('invites.show', $table) }}" class="mt-4 block px-6" wire:navigate>
                <x-coaster
                    :id="$table->id"
                    :day="$table->starts_at->translatedFormat('l')"
                    :time="$table->starts_at->format('H:i')"
                    :place="$table->location"
                    :count="$table->acceptedCount()"
                    :ring="$table->group?->name"
                />
                <span class="mt-5 block font-display text-xl">{{ $table->title }}</span>
                <span class="block text-zinc-500 dark:text-zinc-400">{{ $table->periodLabel() }}</span>
            </a>
        </section>
    @endif

    <section class="mt-8">
        <div class="flex items-baseline justify-between gap-3">
            <flux:heading size="lg" level="2" class="font-display">{{ __('Your plans') }}</flux:heading>
            <flux:link :href="route('invites.index')" class="text-sm" wire:navigate>{{ __('All plans') }}</flux:link>
        </div>

        <ul class="mt-3 space-y-3">
            @forelse ($invites as $invite)
                <li><x-invite.card :invite="$invite" /></li>
            @empty
                <li><flux:text>{{ $table ? __('Nothing else planned yet.') : __('Nothing planned yet. Open a group to see suggestions.') }}</flux:text></li>
            @endforelse
        </ul>
    </section>

    <div class="mt-6 grid grid-cols-2 gap-3">
        <a href="{{ route('ideas.index') }}" class="block min-w-0 rounded-md bg-signal p-4 text-white shadow-[0_3px_0_var(--color-signal-deep)]" wire:navigate>
            <span class="block font-display text-base break-words hyphens-auto">{{ __('Ideas') }}</span>
            <span class="mt-1 block text-sm leading-snug">{{ __('Swipe to tell us what you like doing.') }}</span>
        </a>

        <a href="{{ route('availability.index') }}" class="block min-w-0 rounded-md bg-brand-800 p-4 text-pulp shadow-[0_3px_0_var(--color-brand-950)] dark:bg-pulp dark:text-brand-900 dark:shadow-[0_3px_0_#bfbcb0]" wire:navigate>
            <span class="block font-display text-base break-words hyphens-auto">{{ __('Availability') }}</span>
            <span class="mt-1 block text-sm leading-snug">{{ __('Link your calendar or set when you are free.') }}</span>
        </a>
    </div>

    @if ($events->isNotEmpty())
        <section class="mt-8">
            <flux:heading size="lg" level="2" class="font-display">{{ __('Coming up in town') }}</flux:heading>

            <ul class="mt-3 space-y-3">
                @foreach ($events as $event)
                    <li>
                        <x-event.card :event="$event" :href="route('venues.show', $event->venue)" show-venue />
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</x-layouts::app>
