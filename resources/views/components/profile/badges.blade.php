@props(['badges', 'own' => false])

@if ($badges->isNotEmpty() || $own)
    <section class="mt-8">
        <flux:heading size="lg" level="2" class="font-display">{{ __('Badges') }}</flux:heading>

        @if ($badges->isEmpty())
            <flux:text class="mt-2">{{ __('No badges yet. Check in at a meetup to earn your first.') }}</flux:text>
        @else
            <ul class="mt-3 grid gap-3 sm:grid-cols-2">
                @foreach ($badges as $badge)
                    <li class="flex items-center gap-3 card p-3">
                        <span class="flex size-12 shrink-0 items-center justify-center rounded-full border-3 border-brand-800 bg-pulp text-signal">
                            <flux:icon :name="$badge->icon" class="size-6" />
                        </span>
                        <span>
                            <span class="block font-medium">{{ __($badge->name) }}</span>
                            <span class="block text-sm text-zinc-500">{{ __($badge->description) }}</span>
                        </span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endif
