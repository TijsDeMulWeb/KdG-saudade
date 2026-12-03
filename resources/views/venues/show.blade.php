<x-layouts::app :title="$venue->name">
    <flux:heading size="xl" level="1" class="font-display">{{ $venue->name }}</flux:heading>
    <flux:text class="mt-1">{{ $venue->address }}</flux:text>

    <ul class="mt-3 flex flex-wrap gap-2">
        @foreach ($venue->categories as $category)
            <li class="flex items-center gap-1 rounded-full bg-brand-100 px-3 py-1 text-sm text-brand-900">
                <flux:icon :name="$category->icon" variant="micro" />
                {{ __($category->name) }}
            </li>
        @endforeach
    </ul>

    @if ($venue->photos->isNotEmpty())
        <ul class="mt-4 flex snap-x gap-3 overflow-x-auto">
            @foreach ($venue->photos as $photo)
                <li class="w-64 shrink-0 snap-start">
                    <img src="{{ $photo->url() }}" alt="{{ __('Photo :number of :venue', ['number' => $loop->iteration, 'venue' => $venue->name]) }}" class="aspect-4/3 w-full rounded-2xl object-cover" loading="lazy" />
                </li>
            @endforeach
        </ul>
    @endif

    <p class="mt-4 whitespace-pre-line">{{ $venue->description }}</p>

    <div x-data="venueMap({{ $venue->latitude }}, {{ $venue->longitude }})">
        <div x-ref="map" class="isolate mt-4 h-52 rounded-2xl border bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800"></div>
    </div>

    <section class="mt-8">
        <flux:heading size="lg" level="2" class="font-display">{{ __('Coming up') }}</flux:heading>

        <ul class="mt-3 space-y-3">
            @forelse ($events as $event)
                <li class="rounded-2xl border bg-white p-4 dark:border-zinc-700 dark:bg-zinc-800">
                    <p class="font-medium">{{ $event->title }}</p>
                    <flux:text>{{ $event->periodLabel() }}</flux:text>
                    <flux:text>{{ $event->priceLabel() }}, {{ __(':count places', ['count' => $event->capacity]) }}</flux:text>
                    @if ($event->description)
                        <p class="mt-2 text-sm whitespace-pre-line">{{ $event->description }}</p>
                    @endif
                    @if ($event->visibleGroupOffer())
                        <p class="mt-2 inline-block rounded-full bg-amber-100 px-3 py-0.5 text-sm text-amber-900">{{ $event->visibleGroupOffer() }}</p>
                    @endif
                </li>
            @empty
                <li><flux:text>{{ __('Nothing planned right now.') }}</flux:text></li>
            @endforelse
        </ul>
    </section>
</x-layouts::app>
