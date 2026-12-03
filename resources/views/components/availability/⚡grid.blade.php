<?php

use App\Actions\Availability\CalculateAvailabilityAction;
use App\Availability\AvailabilityWindow;
use App\Enums\Availability;
use App\Models\AvailabilityStatus;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {
    public function boot(): void
    {
        Gate::authorize('manageAvailability', User::class);
    }

    /** Steps through automatic, busy, maybe, free and back to automatic. */
    public function cycle(string $date, int $slotId): void
    {
        $slot = TimeSlot::findOrFail($slotId);

        abort_unless(in_array($date, AvailabilityWindow::dates(), true) && ! $slot->hasPassedOn($date), 422);

        $override = Auth::user()->availabilityOverrides()
            ->where('date', $date)
            ->where('time_slot_id', $slot->id)
            ->with('status')
            ->first();

        $next = match ($override?->status->availability()) {
            null => Availability::Busy,
            Availability::Busy => Availability::Maybe,
            Availability::Maybe => Availability::Free,
            Availability::Free => null,
        };

        if ($next === null) {
            $override?->delete();

            return;
        }

        Auth::user()->availabilityOverrides()->updateOrCreate(
            ['date' => $date, 'time_slot_id' => $slot->id],
            ['availability_status_id' => AvailabilityStatus::forAvailability($next)->id],
        );
    }

    /** @return Collection<int, TimeSlot> */
    #[Computed]
    public function timeSlots(): Collection
    {
        return TimeSlot::orderBy('starts_at_hour')->get();
    }

    /** @return array<string, array<int, Availability>> */
    #[Computed]
    public function availability(): array
    {
        return app(CalculateAvailabilityAction::class)->execute(collect([Auth::user()]), $this->timeSlots)[Auth::id()];
    }

    /** @return array<string, true> */
    #[Computed]
    public function manualCells(): array
    {
        return Auth::user()->availabilityOverrides()
            ->betweenDates(AvailabilityWindow::start()->toDateString(), AvailabilityWindow::end()->toDateString())
            ->get()
            ->mapWithKeys(fn ($override) => ["{$override->date}|{$override->time_slot_id}" => true])
            ->all();
    }
};
?>

<div>
    <x-availability.header :slots="$this->timeSlots" />

    <div class="mt-1 space-y-1">
        @foreach (array_keys($this->availability) as $date)
            <div class="grid grid-cols-[4.5rem_repeat(3,1fr)] items-center gap-1" wire:key="day-{{ $date }}">
                <x-availability.day :date="$date" />

                @foreach ($this->timeSlots as $slot)
                    @if ($slot->hasPassedOn($date))
                        <span class="flex h-11 items-center justify-center rounded-lg bg-zinc-100 text-xs text-zinc-400 dark:bg-zinc-800">{{ __('Past') }}</span>
                    @else
                        <button
                            type="button"
                            wire:click="cycle('{{ $date }}', {{ $slot->id }})"
                            data-test="cell-{{ $date }}-{{ $slot->key }}"
                            aria-label="{{ Carbon\Carbon::parse($date)->translatedFormat('l j F') }}, {{ __($slot->name) }}: {{ $this->availability[$date][$slot->id]->label() }}"
                            @class([
                                'h-11 rounded-lg text-xs font-medium data-loading:opacity-60',
                                $this->availability[$date][$slot->id]->cellClasses(),
                                'ring-2 ring-inset ring-current' => isset($this->manualCells["{$date}|{$slot->id}"]),
                            ])
                        >
                            {{ $this->availability[$date][$slot->id]->label() }}
                        </button>
                    @endif
                @endforeach
            </div>
        @endforeach
    </div>
</div>
