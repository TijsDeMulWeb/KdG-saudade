<x-layouts::app :title="__('Plans')">
    <x-flash-status />

    <flux:heading size="xl" level="1" class="font-display">{{ __('Plans') }}</flux:heading>
    <flux:text class="mt-1">{{ __('This is a prototype: nothing is charged and a plan is active right away.') }}</flux:text>

    <ul class="mt-6 grid gap-4 lg:grid-cols-3">
        @foreach ($plans as $plan)
            <li @class([
                'flex flex-col rounded-2xl border bg-white p-5 dark:bg-zinc-800',
                'border-brand-800 ring-1 ring-brand-800 dark:border-brand-300 dark:ring-brand-300' => $plan->is($currentPlan),
                'dark:border-zinc-700' => ! $plan->is($currentPlan),
            ])>
                <flux:heading size="lg" level="2" class="font-display">{{ $plan->name }}</flux:heading>
                <p class="mt-1 text-lg font-medium">{{ $plan->priceLabel() }}</p>

                <ul class="mt-3 flex-1 space-y-2 text-sm">
                    @if ($plan->audience === App\Models\Plan::VENUE)
                        <li class="flex gap-2"><flux:icon.check variant="micro" class="mt-0.5 shrink-0 text-accent" />{{ __('Venue profile and events, suggested on merit') }}</li>
                    @else
                        <li class="flex gap-2"><flux:icon.check variant="micro" class="mt-0.5 shrink-0 text-accent" />{{ __('Friends, groups, availability and plans') }}</li>
                    @endif

                    @foreach ($plan->features() as $feature)
                        <li class="flex gap-2"><flux:icon.check variant="micro" class="mt-0.5 shrink-0 text-accent" />{{ $feature->label() }}</li>
                    @endforeach
                </ul>

                @if ($plan->is($currentPlan))
                    <flux:button class="mt-4 w-full" disabled>{{ __('Your plan') }}</flux:button>
                @else
                    <form method="POST" action="{{ route('subscriptions.update') }}" class="mt-4">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="plan" value="{{ $plan->key }}" />
                        <flux:button type="submit" variant="primary" class="w-full" data-test="choose-{{ $plan->key }}">{{ __('Choose :plan', ['plan' => $plan->name]) }}</flux:button>
                    </form>
                @endif
            </li>
        @endforeach
    </ul>
</x-layouts::app>
