<?php

use App\Statistics\VenueStatistics;
use Livewire\Attributes\Url;
use Livewire\Component;

new class extends Component {
    public const array PERIODS = [7, 30];

    #[Url]
    public int $days = 30;

    public function mount(): void
    {
        $this->authorize('viewVenueDashboard', App\Models\User::class);
    }

    /** @return array<string, mixed> */
    public function with(): array
    {
        $this->authorize('viewVenueDashboard', App\Models\User::class);

        $venue = auth()->user()->venue;
        $days = in_array($this->days, self::PERIODS, true) ? $this->days : 30;
        $statistics = new VenueStatistics($venue, $days);
        $basic = auth()->user()->can('viewStatistics', $venue);
        $extended = auth()->user()->can('viewExtendedStatistics', $venue);

        return [
            'basic' => $basic,
            'extended' => $extended,
            'totals' => $basic ? $statistics->totals() : null,
            'events' => $basic ? $statistics->perEvent() : null,
            'perDay' => $extended ? $statistics->perDay() : null,
            'ageGroups' => $extended ? $statistics->perAgeGroup() : null,
        ];
    }
};
?>

<section class="mt-8">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <flux:heading size="lg" level="2" class="font-display">{{ __('Statistics') }}</flux:heading>

        @if ($basic)
            <flux:radio.group wire:model.live="days" variant="segmented" size="sm" :aria-label="__('Period')">
                @foreach (self::PERIODS as $period)
                    <flux:radio :value="$period" :label="__(':count days', ['count' => $period])" />
                @endforeach
            </flux:radio.group>
        @endif
    </div>

    @if (! $basic)
        <div class="mt-3 rounded-2xl border bg-white p-5 dark:border-zinc-700 dark:bg-zinc-800">
            <p class="font-medium">{{ __('See how often groups get to see you, and how many say yes.') }}</p>
            <flux:text class="mt-1">{{ __('Statistics come with the Simple and Plus plans.') }}</flux:text>
            <flux:button variant="primary" class="mt-3" :href="route('plans.index')" wire:navigate>{{ __('View plans') }}</flux:button>
        </div>
    @else
        <dl @class(['mt-3 grid grid-cols-2 gap-3', 'lg:grid-cols-5' => $extended, 'lg:grid-cols-4' => ! $extended])>
            @foreach ([__('Times suggested') => $totals['shown'], __('Plans made') => $totals['plans'], __('Friends invited') => $totals['invited'], __('Accepted') => $totals['accepted']] as $label => $value)
                <div class="rounded-2xl border bg-white p-4 dark:border-zinc-700 dark:bg-zinc-800">
                    <dt class="text-sm text-zinc-500">{{ $label }}</dt>
                    <dd class="mt-1 font-display text-3xl">{{ number_format($value) }}</dd>
                </div>
            @endforeach

            @if ($extended)
                <div class="rounded-2xl border bg-white p-4 dark:border-zinc-700 dark:bg-zinc-800">
                    <dt class="text-sm text-zinc-500">{{ __('Suggestion to plan') }}</dt>
                    <dd class="mt-1 font-display text-3xl">{{ App\Statistics\VenueStatistics::percentage($totals['plans'], $totals['shown']) }}</dd>
                </div>
            @endif
        </dl>

        @if ($extended)
            <div class="mt-4 grid gap-3 lg:grid-cols-3">
                <x-chart.columns :title="__('Times suggested per day')" :values="array_map(fn ($day) => $day['shown'], $perDay)" />
                <x-chart.columns :title="__('Plans made per day')" :values="array_map(fn ($day) => $day['plans'], $perDay)" />
                <x-chart.columns :title="__('Accepted per day')" :values="array_map(fn ($day) => $day['accepted'], $perDay)" />
            </div>

            <div class="mt-3 grid gap-3 lg:grid-cols-2">
                <x-chart.bars :title="__('Times suggested by age')" :values="array_column($ageGroups, 'shown', 'label')" />
                <x-chart.bars :title="__('Accepted by age')" :values="array_column($ageGroups, 'accepted', 'label')" />
            </div>
        @else
            <flux:text class="mt-3">
                <flux:link :href="route('plans.index')" wire:navigate>{{ __('Plus') }}</flux:link>
                {{ __('adds conversion and charts per day and per age group.') }}
            </flux:text>
        @endif

        <div class="mt-4 overflow-x-auto rounded-2xl border bg-white dark:border-zinc-700 dark:bg-zinc-800">
            <table class="w-full text-sm">
                <caption class="px-4 pt-4 text-start font-medium">{{ __('Per event') }}</caption>
                <thead class="text-zinc-500">
                    <tr>
                        <th scope="col" class="px-4 py-2 text-start font-normal">{{ __('Event') }}</th>
                        <th scope="col" class="px-4 py-2 text-end font-normal">{{ __('Suggested') }}</th>
                        <th scope="col" class="px-4 py-2 text-end font-normal">{{ __('Plans') }}</th>
                        <th scope="col" class="px-4 py-2 text-end font-normal">{{ __('Accepted') }}</th>
                        @if ($extended)
                            <th scope="col" class="px-4 py-2 text-end font-normal">{{ __('Suggestion to plan') }}</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="tabular-nums">
                    @forelse ($events as $event)
                        <tr wire:key="event-{{ $event->id }}" class="border-t dark:border-zinc-700">
                            <th scope="row" class="px-4 py-2 text-start font-normal">
                                {{ $event->title }}
                                <span class="block text-zinc-500">{{ $event->starts_at->format('D j M H:i') }}</span>
                            </th>
                            <td class="px-4 py-2 text-end">{{ $event->impressions_count }}</td>
                            <td class="px-4 py-2 text-end">{{ $event->invites_count }}</td>
                            <td class="px-4 py-2 text-end">{{ $event->accepted_count }}</td>
                            @if ($extended)
                                <td class="px-4 py-2 text-end">{{ App\Statistics\VenueStatistics::percentage($event->invites_count, $event->impressions_count) }}</td>
                            @endif
                        </tr>
                    @empty
                        <tr class="border-t dark:border-zinc-700"><td colspan="5" class="px-4 py-3">{{ __('No events in this period.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</section>
