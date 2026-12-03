@props(['photos', 'person', 'own' => false])

@if ($photos->isNotEmpty() || $own)
    <section class="mt-8">
        <flux:heading size="lg" level="2" class="font-display">{{ __('Photos') }}</flux:heading>

        @if ($photos->isEmpty())
            <flux:text class="mt-2">{{ __('No photos yet. Add one to a meetup album and choose to show it here.') }}</flux:text>
        @else
            <ul class="mt-3 grid grid-cols-3 gap-2">
                @foreach ($photos as $photo)
                    <li>
                        <a href="{{ $photo->url() }}" target="_blank" rel="noopener">
                            <img src="{{ $photo->url() }}" alt="{{ __('Photo :number of :name', ['number' => $loop->iteration, 'name' => $person->name]) }}" class="aspect-square w-full rounded-xl object-cover" loading="lazy" />
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endif
