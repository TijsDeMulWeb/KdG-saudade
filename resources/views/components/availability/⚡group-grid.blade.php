<?php

use App\Actions\Availability\CalculateAvailabilityAction;
use App\Availability\AvailabilityWindow;
use App\Enums\Availability;
use App\Models\Group;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component {
    #[Locked]
    public Group $group;

    public ?string $selectedDate = null;

    public ?int $selectedSlotId = null;

    public function mount(): void
    {
        Gate::authorize('view', $this->group);
    }

    public function hydrate(): void
    {
        Gate::authorize('view', $this->group);
    }

    public function select(string $date, int $slotId): void
    {
        $isSelected = $this->selectedDate === $date && $this->selectedSlotId === $slotId;

        $this->selectedDate = $isSelected ? null : $date;
        $this->selectedSlotId = $isSelected ? null : $slotId;
    }

    /** @return Collection<int, TimeSlot> */
    #[Computed]
    public function timeSlots(): Collection
    {
        return TimeSlot::orderBy('starts_at_hour')->get();
    }

    /** @return Collection<int, User> */
    #[Computed]
    public function members(): Collection
    {
        return $this->group->members()->orderBy('name')->get();
    }

    /** @return array<int, array<string, array<int, Availability>>> */
    #[Computed]
    public function availability(): array
    {
        return app(CalculateAvailabilityAction::class)->execute($this->members, $this->timeSlots);
    }

    public function freeCount(string $date, int $slotId): int
    {
        return count(array_filter(
            $this->availability,
            fn (array $days) => $days[$date][$slotId] === Availability::Free,
        ));
    }

    public function countClasses(int $free): string
    {
        if ($free === $this->members->count()) {
            return Availability::Free->cellClasses();
        }

        if ($free >= 2) {
            return Availability::Maybe->cellClasses();
        }

        return Availability::Busy->cellClasses();
    }

    /** @return array<string, list<string>> Member names per availability label. */
    #[Computed]
    public function selection(): array
    {
        if (! $this->selectedDate || ! $this->selectedSlotId) {
            return [];
        }

        $names = [];

        foreach ($this->members as $member) {
            $availability = $this->availability[$member->id][$this->selectedDate][$this->selectedSlotId] ?? null;

            if ($availability) {
                $names[$availability->label()][] = $member->name;
            }
        }

        return $names;
    }

    /** @return list<string> */
    #[Computed]
    public function dates(): array
    {
        return AvailabilityWindow::dates();
    }

    /** @return list<string> Members who show as free simply because we know nothing about them. */
    #[Computed]
    public function unknownMembers(): array
    {
        return $this->group->members()
            ->whereNull('ics_url')
            ->whereDoesntHave('busyPeriods')
            ->whereDoesntHave('availabilityOverrides')
            ->orderBy('name')
            ->pluck('name')
            ->all();
    }
};
?>

<div>
    <div class="flex items-center justify-between gap-4">
        <flux:heading size="lg" level="2" class="font-display">{{ __('Who is free') }}</flux:heading>
        <flux:link :href="route('availability.index')" class="text-sm" wire:navigate>{{ __('My availability') }}</flux:link>
    </div>

    @if ($this->unknownMembers)
        <flux:text class="mt-1 text-sm">{{ __('Nothing known yet about :names, so they count as free.', ['names' => implode(', ', $this->unknownMembers)]) }}</flux:text>
    @endif

    <div class="mt-3">
        <x-availability.header :slots="$this->timeSlots" />

        <div class="mt-1 space-y-1">
            @foreach ($this->dates as $date)
                <div wire:key="day-{{ $date }}">
                    <div class="grid grid-cols-[4.5rem_repeat(3,1fr)] items-center gap-1">
                        <x-availability.day :date="$date" />

                        @foreach ($this->timeSlots as $slot)
                            @if ($slot->hasPassedOn($date))
                                <span class="flex h-11 items-center justify-center rounded-lg bg-zinc-100 text-xs text-zinc-400 dark:bg-zinc-800">{{ __('Past') }}</span>
                            @else
                                <button
                                    type="button"
                                    wire:click="select('{{ $date }}', {{ $slot->id }})"
                                    aria-expanded="{{ $selectedDate === $date && $selectedSlotId === $slot->id ? 'true' : 'false' }}"
                                    data-test="group-cell-{{ $date }}-{{ $slot->key }}"
                                    @class([
                                        'h-11 rounded-lg text-xs font-medium',
                                        $this->countClasses($this->freeCount($date, $slot->id)),
                                        'ring-2 ring-inset ring-current' => $selectedDate === $date && $selectedSlotId === $slot->id,
                                    ])
                                >
                                    {{ __(':free/:total free', ['free' => $this->freeCount($date, $slot->id), 'total' => $this->members->count()]) }}
                                </button>
                            @endif
                        @endforeach
                    </div>

                    @if ($selectedDate === $date)
                        <dl class="my-2 space-y-1 rounded-xl border bg-white p-3 text-sm dark:border-zinc-700 dark:bg-zinc-900">
                            @foreach ($this->selection as $label => $names)
                                <div class="flex gap-2">
                                    <dt class="w-14 shrink-0 font-medium">{{ $label }}</dt>
                                    <dd>{{ implode(', ', $names) }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
