@props(['invite'])

<section class="mt-8">
    <flux:heading size="lg" level="2" class="font-display">{{ __('Album') }}</flux:heading>
    <flux:text class="mt-1">{{ __('Everyone who joined sees these.') }}</flux:text>

    <form method="POST" action="{{ route('meetupPhotos.store', $invite) }}" enctype="multipart/form-data" class="mt-3 flex items-end gap-2">
        @csrf
        <div class="min-w-0 flex-1">
            <flux:input type="file" name="photo" accept="image/jpeg,image/png,image/webp" :label="__('Add a photo')" required />
        </div>
        <flux:button type="submit" variant="primary" icon="arrow-up-tray">{{ __('Upload') }}</flux:button>
    </form>

    <ul class="mt-4 grid grid-cols-2 gap-3">
        @forelse ($invite->photos()->with('user')->latest()->get() as $photo)
            <li>
                <a href="{{ $photo->url() }}" target="_blank" rel="noopener">
                    <img src="{{ $photo->url() }}" alt="{{ __('Photo by :name', ['name' => $photo->user->name]) }}" class="aspect-square w-full rounded-md border-4 border-pulp object-cover" loading="lazy" />
                </a>
                <div class="mt-1 flex items-center justify-between gap-1">
                    <span class="truncate text-sm text-zinc-500">{{ $photo->user->name }}</span>

                    <span class="flex">
                        @can('update', $photo)
                            <form method="POST" action="{{ route('meetupPhotos.update', $photo) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="on_profile" value="{{ $photo->on_profile ? 0 : 1 }}">
                                <flux:button type="submit" size="xs" variant="ghost" :icon="$photo->on_profile ? 'eye' : 'eye-slash'" :aria-label="$photo->on_profile ? __('Hide from my profile') : __('Show on my profile')" :title="$photo->on_profile ? __('Hide from my profile') : __('Show on my profile')" />
                            </form>
                        @endcan
                        @can('delete', $photo)
                            <form method="POST" action="{{ route('meetupPhotos.destroy', $photo) }}" onsubmit="return confirm(@js(__('Delete this photo?')))">
                                @csrf
                                @method('DELETE')
                                <flux:button type="submit" size="xs" variant="ghost" icon="trash" :aria-label="__('Delete photo')" />
                            </form>
                        @endcan
                    </span>
                </div>
            </li>
        @empty
            <li class="col-span-2"><flux:text>{{ __('No photos yet.') }}</flux:text></li>
        @endforelse
    </ul>
</section>
