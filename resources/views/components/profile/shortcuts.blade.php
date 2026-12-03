<nav aria-label="{{ __('Your settings') }}" class="card mt-8 divide-y-2 divide-dashed divide-zinc-300 dark:divide-zinc-600">
    @can('viewApp', App\Models\User::class)
        <a href="{{ route('availability.index') }}" class="block p-4" wire:navigate>
            <span class="block font-bold">{{ __('Availability') }}</span>
            <span class="block text-sm text-zinc-500">{{ __('Link your calendar or set when you are free.') }}</span>
        </a>
        <a href="{{ route('ideas.index') }}" class="block p-4" wire:navigate>
            <span class="block font-bold">{{ __('Ideas') }}</span>
            <span class="block text-sm text-zinc-500">{{ __('Swipe to tell us what you like doing.') }}</span>
        </a>
        <a href="{{ route('homeArea.edit') }}" class="block p-4" wire:navigate>
            <span class="block font-bold">{{ __('Home area') }}</span>
            <span class="block text-sm text-zinc-500">{{ __('Get places closer by.') }}</span>
        </a>
    @endcan
</nav>
