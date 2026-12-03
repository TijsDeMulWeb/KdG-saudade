<?php

use App\Models\CategoryScore;
use App\Models\IdeaCard;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component {
    public const int ONBOARDING_CARDS = 8;

    #[Locked]
    public bool $onboarding = false;

    public function boot(): void
    {
        Gate::authorize('viewApp', User::class);
    }

    public function swipe(int $cardId, bool $liked): void
    {
        Auth::user()->swipes()->firstOrCreate(
            ['idea_card_id' => IdeaCard::findOrFail($cardId)->id],
            ['liked' => $liked],
        );
    }

    public function undo(): void
    {
        Auth::user()->swipes()->latest('id')->first()?->delete();
    }

    public function startOver(): void
    {
        Auth::user()->swipes()->with('ideaCard')->get()->each->delete();
    }

    public function finish(): void
    {
        Auth::user()->forceFill(['onboarded_at' => now()])->save();

        $this->redirectRoute('app.index', navigate: true);
    }

    #[Computed]
    public function swipedCount(): int
    {
        return Auth::user()->swipes()->count();
    }

    #[Computed]
    public function card(): ?IdeaCard
    {
        if ($this->onboarding && $this->swipedCount >= self::ONBOARDING_CARDS) {
            return null;
        }

        return IdeaCard::notSwipedBy(Auth::user())->with('category')->orderBy('id')->first();
    }

    /** @return Collection<int, CategoryScore> */
    #[Computed]
    public function favourites(): Collection
    {
        return Auth::user()->categoryScores()->liked()->with('category')->limit(5)->get();
    }
};
?>

<div>
    @if ($onboarding)
        <flux:text class="mb-3 text-sm" aria-live="polite">{{ __(':done of :total', ['done' => min($this->swipedCount, $this::ONBOARDING_CARDS), 'total' => $this::ONBOARDING_CARDS]) }}</flux:text>
    @endif

    @if ($this->card)
        <div class="overflow-x-clip" wire:key="card-{{ $this->card->id }}" x-data="swipeCard({{ $this->card->id }})">
            <article
                tabindex="0"
                class="relative flex min-h-80 touch-pan-y select-none flex-col items-center justify-center gap-3 rounded-3xl border bg-white p-6 text-center shadow-sm outline-accent motion-safe:transition-transform dark:border-zinc-700 dark:bg-zinc-800"
                x-bind="card"
                data-test="idea-card"
            >
                <span class="absolute top-4 left-4 rounded-full bg-emerald-100 px-3 py-1 text-sm font-medium text-emerald-900" x-show="offset > 40" x-cloak>{{ __('Yes') }}</span>
                <span class="absolute top-4 right-4 rounded-full bg-rose-100 px-3 py-1 text-sm font-medium text-rose-900" x-show="offset < -40" x-cloak>{{ __('No') }}</span>

                <flux:icon :name="$this->card->category->icon" class="size-16 text-accent" />
                <flux:text class="text-sm font-medium">{{ __($this->card->category->name) }}</flux:text>
                <flux:heading size="xl" level="2" class="font-display">{{ $this->card->title }}</flux:heading>
                <flux:text>{{ $this->card->description }}</flux:text>
            </article>

            <div class="mt-4 grid grid-cols-2 gap-3">
                <flux:button icon="x-mark" wire:click="swipe({{ $this->card->id }}, false)" data-test="swipe-no">{{ __('Not for me') }}</flux:button>
                <flux:button variant="primary" icon="heart" wire:click="swipe({{ $this->card->id }}, true)" data-test="swipe-yes">{{ __('I like this') }}</flux:button>
            </div>
        </div>
    @else
        <div class="rounded-3xl border bg-white p-6 text-center dark:border-zinc-700 dark:bg-zinc-800">
            <flux:heading size="lg" level="2" class="font-display">{{ $onboarding ? __('That is enough to start') : __('You have seen every idea') }}</flux:heading>

            @if ($this->favourites->isNotEmpty())
                <flux:text class="mt-2">{{ __('You like:') }}</flux:text>
                <ul class="mt-2 flex flex-wrap justify-center gap-2">
                    @foreach ($this->favourites as $favourite)
                        <li class="flex items-center gap-1 rounded-full bg-brand-100 px-3 py-1 text-sm text-brand-900" wire:key="favourite-{{ $favourite->id }}">
                            <flux:icon :name="$favourite->category->icon" variant="micro" />
                            {{ __($favourite->category->name) }}
                        </li>
                    @endforeach
                </ul>
            @endif

            @unless ($onboarding)
                <flux:button class="mt-4" icon="arrow-path" wire:click="startOver" wire:confirm="{{ __('Forget all your swipes and start again?') }}">{{ __('Start over') }}</flux:button>
            @endunless
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between gap-3">
        @if ($this->swipedCount > 0)
            <flux:button variant="ghost" size="sm" icon="arrow-uturn-left" wire:click="undo">{{ __('Undo') }}</flux:button>
        @else
            <span></span>
        @endif

        @if ($onboarding)
            <flux:button :variant="$this->card ? 'ghost' : 'primary'" wire:click="finish">{{ $this->card ? __('Skip for now') : __('Go to Saudade') }}</flux:button>
        @endif
    </div>
</div>
