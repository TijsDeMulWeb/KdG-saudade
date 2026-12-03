@props(['photos', 'person'])

@if ($photos->isNotEmpty())
    <section class="mt-8">
        <flux:heading size="lg" level="2" class="font-display">{{ __('Photos') }}</flux:heading>

        <ul class="mt-3 grid grid-cols-3 gap-2">
            @foreach ($photos as $photo)
                <li>
                    <a href="{{ $photo->url() }}" target="_blank" rel="noopener">
                        <img src="{{ $photo->url() }}" alt="{{ __('Photo :number of :name', ['number' => $loop->iteration, 'name' => $person->name]) }}" class="aspect-square w-full rounded-xl object-cover" loading="lazy" />
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
@endif
