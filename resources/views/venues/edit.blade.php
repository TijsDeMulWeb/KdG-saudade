<x-layouts::app :title="__('Venue profile')">
    <x-flash-status />

    <div class="flex flex-wrap items-center justify-between gap-4">
        <flux:heading size="xl" level="1" class="font-display">{{ __('Venue profile') }}</flux:heading>
        <flux:button :href="route('venues.show', $venue)" icon="eye" wire:navigate>{{ __('Public page') }}</flux:button>
    </div>

    <section class="mt-6 max-w-2xl">
        <flux:heading level="2">{{ __('Photos') }}</flux:heading>
        <flux:error name="photo" />

        @if ($venue->photos->isNotEmpty())
            <ul class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4">
                @foreach ($venue->photos as $photo)
                    <li>
                        <img src="{{ $photo->url() }}" alt="{{ __('Photo :number of :venue', ['number' => $loop->iteration, 'venue' => $venue->name]) }}" class="aspect-square w-full rounded-xl object-cover" />

                        <form method="POST" action="{{ route('venuePhotos.destroy', $photo) }}" class="mt-1">
                            @csrf
                            @method('DELETE')
                            <flux:button type="submit" size="xs" variant="ghost" icon="trash">{{ __('Remove') }}</flux:button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('venuePhotos.store') }}" enctype="multipart/form-data" class="mt-3 flex flex-wrap items-center gap-3">
            @csrf
            <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" required aria-label="{{ __('Choose a photo') }}" class="text-sm file:mr-3 file:rounded-lg file:border file:bg-white file:px-3 file:py-2 dark:file:border-zinc-700 dark:file:bg-zinc-800 dark:file:text-zinc-100" />
            <flux:button type="submit" icon="arrow-up-tray">{{ __('Upload') }}</flux:button>
        </form>
    </section>

    <form method="POST" action="{{ route('venues.update') }}" class="mt-8 max-w-2xl space-y-5">
        @csrf
        @method('PUT')
        <x-venue.form :venue="$venue" :categories="$categories" />
        <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
    </form>
</x-layouts::app>
