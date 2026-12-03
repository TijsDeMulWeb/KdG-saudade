<?php

use App\Availability\AvailabilityWindow;
use App\Models\Category;
use App\Models\Venue;
use App\Suggestions\Coordinates;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as BaseCollection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

new class extends Component {
    protected const array ANTWERP = [51.2194, 4.4025];

    #[Url]
    public string $category = '';

    public function updatedCategory(): void
    {
        $this->dispatch('venues-changed', pins: $this->pins());
    }

    #[Computed]
    public function categories(): Collection
    {
        return Category::orderBy('name')->get();
    }

    /** @return BaseCollection<int, Venue> Featured first, then nearest when the viewer has a home area. */
    #[Computed]
    public function venues(): BaseCollection
    {
        $venues = Venue::with([
            'plan',
            'events' => fn ($events) => $events->upcoming()
                ->where('starts_at', '<', AvailabilityWindow::end())
                ->when($this->category !== '', fn ($events) => $events->whereRelation('category', 'key', $this->category)),
        ])
            ->when($this->category !== '', fn ($query) => $query->offering($this->category))
            ->orderBy('name')
            ->get();

        $home = auth()->user()->homeArea();

        if ($home) {
            $venues = $venues->sortBy(fn (Venue $venue) => $home->kilometersTo($venue->location()));
        }

        // Sorting is stable, so both halves keep their order.
        return $venues->sortByDesc(fn (Venue $venue) => $venue->isFeaturedFor(auth()->user()))->values()->toBase();
    }

    /** @return array{float, float} */
    public function center(): array
    {
        $home = auth()->user()->homeArea();

        return $home ? [$home->latitude, $home->longitude] : self::ANTWERP;
    }

    public function distanceTo(Venue $venue): ?float
    {
        return auth()->user()->homeArea()?->kilometersTo($venue->location());
    }

    /** @return list<array<string, mixed>> */
    public function pins(): array
    {
        return $this->venues->map(fn (Venue $venue) => [
            'name' => $venue->name,
            'url' => route('venues.show', $venue),
            'latitude' => $venue->latitude,
            'longitude' => $venue->longitude,
            'featured' => $venue->isFeaturedFor(auth()->user()),
            'next' => $venue->events->first()?->title,
        ])->values()->all();
    }
};
?>

<div>
    <div wire:ignore x-data="discoveryMap(@js($this->center()), @js($this->pins()))" x-on:venues-changed.window="update($event.detail.pins)">
        <div x-ref="map" class="card isolate h-96 overflow-hidden"></div>
    </div>

    <fieldset class="mt-4 min-w-0">
        <legend class="sr-only">{{ __('Show') }}</legend>

        <div class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-2">
            @foreach (['' => 'Everything', ...$this->categories->pluck('name', 'key')] as $key => $name)
                <label class="card relative shrink-0 cursor-pointer px-3 py-2 text-sm font-bold has-checked:bg-signal has-checked:text-white has-focus-visible:ring-2 has-focus-visible:ring-signal" wire:key="filter-{{ $key }}">
                    <input type="radio" wire:model.live="category" value="{{ $key }}" class="sr-only">
                    {{ __($name) }}
                </label>
            @endforeach
        </div>
    </fieldset>

    <ul class="mt-4 space-y-3">
        @forelse ($this->venues as $venue)
            <li wire:key="venue-{{ $venue->id }}">
                <a href="{{ route('venues.show', $venue) }}" class="block card p-4" wire:navigate>
                    <span class="flex items-start justify-between gap-3">
                        <span class="text-lg leading-snug font-bold">{{ $venue->name }}</span>
                        @if ($venue->isFeaturedFor(auth()->user()))
                            <span class="stamp">{{ __('Featured') }}</span>
                        @endif
                    </span>
                    <span class="block text-sm text-zinc-500">
                        {{ $venue->address }}@if ($this->distanceTo($venue) !== null), {{ __(':km km', ['km' => number_format($this->distanceTo($venue), 1)]) }}@endif
                    </span>
                    @foreach ($venue->events->take(2) as $event)
                        <span class="mt-1 block text-sm">{{ $event->title }}, {{ $event->starts_at->translatedFormat('D j M H:i') }}</span>
                    @endforeach
                </a>
            </li>
        @empty
            <li><flux:text>{{ __('Nothing here for this category yet.') }}</flux:text></li>
        @endforelse
    </ul>
</div>
