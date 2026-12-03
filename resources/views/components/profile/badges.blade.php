@props(['badges'])

@if ($badges->isNotEmpty())
    <section class="mt-8">
        <flux:heading size="lg" level="2" class="font-display">{{ __('Badges') }}</flux:heading>

        <ul class="mt-3 grid grid-cols-2 gap-3">
            @foreach ($badges as $badge)
                <li class="flex items-center gap-3 rounded-2xl border bg-white p-3 dark:border-zinc-700 dark:bg-zinc-800">
                    <flux:icon :name="$badge->icon" class="size-8 shrink-0 text-accent" />
                    <span>
                        <span class="block font-medium">{{ __($badge->name) }}</span>
                        <span class="block text-sm text-zinc-500">{{ __($badge->description) }}</span>
                    </span>
                </li>
            @endforeach
        </ul>
    </section>
@endif
