<x-layouts::app :title="__('People')">
    <x-flash-status />

    <div class="flex items-center justify-between gap-4">
        <flux:heading size="xl" level="1" class="font-display">{{ __('People') }}</flux:heading>
        <flux:button variant="primary" icon="magnifying-glass" :href="route('people.search')" wire:navigate>
            {{ __('Find people') }}
        </flux:button>
    </div>

    @if($followRequests->isNotEmpty())
        <section class="mt-6">
            <flux:heading level="2">{{ __('Follow requests') }}</flux:heading>
            <ul class="mt-2 flex flex-col gap-2">
                @foreach($followRequests as $follow)
                    <x-follow-request-row :follow="$follow" :person="$follow->follower" />
                @endforeach
            </ul>
        </section>
    @endif

    <section class="mt-6">
        <flux:heading level="2">{{ __('Friends') }}</flux:heading>
        <flux:text class="mt-1">{{ __('You follow each other, so you can plan together.') }}</flux:text>

        @if($friends->isNotEmpty())
            <ul class="mt-2 flex flex-col gap-2">
                @foreach($friends as $person)
                    <x-person-row :person="$person">
                        <x-follow-button :person="$person" />
                        <x-remove-follower-button :person="$person" />
                    </x-person-row>
                @endforeach
            </ul>
        @endif
    </section>

    @if($following->isNotEmpty())
        <section class="mt-6">
            <flux:heading level="2">{{ __('You follow') }}</flux:heading>
            <ul class="mt-2 flex flex-col gap-2">
                @foreach($following as $person)
                    <x-person-row :person="$person">
                        <x-follow-button :person="$person" />
                    </x-person-row>
                @endforeach
            </ul>
        </section>
    @endif

    @if($followers->isNotEmpty())
        <section class="mt-6">
            <flux:heading level="2">{{ __('Follows you') }}</flux:heading>
            <ul class="mt-2 flex flex-col gap-2">
                @foreach($followers as $person)
                    <x-person-row :person="$person">
                        <x-follow-button :person="$person" />
                        <x-remove-follower-button :person="$person" />
                    </x-person-row>
                @endforeach
            </ul>
        </section>
    @endif
</x-layouts::app>
