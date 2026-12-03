<x-layouts::app :title="__('Find people')">
    <x-flash-status />

    <flux:heading size="xl" level="1" class="font-display">{{ __('Find people') }}</flux:heading>

    <form method="GET" action="{{ route('people.search') }}" class="mt-6">
        <flux:field>
            <flux:label>{{ __('Search by username') }}</flux:label>
            <div class="flex gap-2">
                <flux:input name="search" type="search" :value="old('search', $search)" autocapitalize="none" autocomplete="off" required minlength="2" />
                <flux:button type="submit" variant="primary" icon="magnifying-glass">{{ __('Search') }}</flux:button>
            </div>
            <flux:error name="search" />
        </flux:field>
    </form>

    @if($results)
        @if($results->isEmpty())
            <flux:text class="mt-4">{{ __('Nobody found with a username starting with ":search".', ['search' => $search]) }}</flux:text>
        @else
            <ul class="mt-4 flex flex-col gap-2">
                @foreach($results as $person)
                    <x-person-row :person="$person">
                        <x-follow-button :person="$person" />
                    </x-person-row>
                @endforeach
            </ul>
        @endif
    @endif

    <section class="mt-10">
        <flux:heading level="2">{{ __('Your invite link') }}</flux:heading>
        <flux:text class="mt-1">{{ __('It opens your profile, where people can follow you.') }}</flux:text>
        <flux:input class="mt-3" :value="$inviteLink" readonly copyable :aria-label="__('Your invite link')" />
    </section>
</x-layouts::app>
