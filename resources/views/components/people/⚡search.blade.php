<?php

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

new class extends Component {
    #[Url(except: '')]
    public string $search = '';

    public function boot(): void
    {
        Gate::authorize('viewApp', User::class);
    }

    #[Computed]
    public function term(): ?string
    {
        $term = Str::of($this->search)->trim()->ltrim('@')->remove('%')->limit(50, '')->toString();

        return Str::length($term) < 2 ? null : $term;
    }

    /** @return Collection<int, User> */
    #[Computed]
    public function results(): Collection
    {
        return User::permission('be discoverable')
            ->whereKeyNot(Auth::id())
            ->matching((string) $this->term)
            ->withFollowStateFor(Auth::user())
            ->orderBy('name')
            ->limit(20)
            ->get();
    }

    /** @return Collection<int, User> */
    #[Computed]
    public function suggestions(): Collection
    {
        return User::permission('be discoverable')
            ->suggestedFor(Auth::user())
            ->withFollowStateFor(Auth::user())
            ->limit(5)
            ->get();
    }
}; ?>

<div>
    <flux:input
        wire:model.live.debounce.250ms="search"
        type="search"
        icon="magnifying-glass"
        :aria-label="__('Search by name or username')"
        :placeholder="__('Name or username')"
        autocapitalize="none"
        autocomplete="off"
    />

    <div aria-live="polite">
        @if($this->term)
            @if($this->results->isEmpty())
                <flux:text class="mt-4">{{ __('Nobody found for ":search".', ['search' => $this->term]) }}</flux:text>
            @else
                <ul class="mt-4 flex flex-col gap-2">
                    @foreach($this->results as $person)
                        <x-person-row :person="$person" wire:key="result-{{ $person->id }}">
                            <x-follow-button :person="$person" />
                        </x-person-row>
                    @endforeach
                </ul>
            @endif
        @elseif($this->suggestions->isNotEmpty())
            <section class="mt-6">
                <flux:heading level="2">{{ __('Suggested for you') }}</flux:heading>
                <flux:text class="mt-1">{{ __('People you follow also follow them.') }}</flux:text>
                <ul class="mt-2 flex flex-col gap-2">
                    @foreach($this->suggestions as $person)
                        <x-person-row :person="$person" wire:key="suggestion-{{ $person->id }}">
                            <x-follow-button :person="$person" />
                        </x-person-row>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
</div>
