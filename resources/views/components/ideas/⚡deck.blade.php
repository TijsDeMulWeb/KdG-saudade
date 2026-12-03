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
                class="relative flex min-h-80 touch-pan-y select-none flex-col items-center justify-center gap-4 rounded-md bg-pulp p-6 text-center text-brand-900 shadow-[0_4px_0_#bfbcb0,0_18px_24px_-10px_rgb(0_0_0/0.4)] outline-accent motion-safe:transition-transform"
                x-bind="card"
                data-test="idea-card"
            >
                <span class="stamp absolute top-4 left-4 bg-brand-800!" x-show="offset > 40" x-cloak>{{ __('Yes') }}</span>
                <span class="stamp absolute top-4 right-4" x-show="offset < -40" x-cloak>{{ __('No') }}</span>

                <p class="font-semibold text-signal">{{ __($this->card->category->name) }}</p>
                <h2 class="font-display text-3xl leading-tight text-balance">{{ __($this->card->title) }}</h2>
                <p class="max-w-xs text-lg">{{ __($this->card->description) }}</p>
            </article>

            <div class="mt-4 grid grid-cols-2 gap-3">
                <flux:button icon="x-mark" wire:click="swipe({{ $this->card->id }}, false)" data-test="swipe-no">{{ __('Not for me') }}</flux:button>
                <flux:button variant="primary" icon="heart" wire:click="swipe({{ $this->card->id }}, true)" data-test="swipe-yes">{{ __('I like this') }}</flux:button>
            </div>
        </div>
    @else
        <div class="card p-6 text-center">
            <flux:heading size="lg" level="2" class="font-display">{{ $onboarding ? __('That is enough to start') : __('You have seen every idea') }}</flux:heading>

            @if ($this->favourites->isNotEmpty())
                <flux:text class="mt-2">{{ __('You like:') }}</flux:text>
                <ul class="mt-2 flex flex-wrap justify-center gap-2">
                    @foreach ($this->favourites as $favourite)
                        <li class="chip" wire:key="favourite-{{ $favourite->id }}">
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
