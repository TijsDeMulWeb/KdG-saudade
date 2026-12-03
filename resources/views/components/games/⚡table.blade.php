<?php

use App\Actions\Games\CallLastAction;
use App\Actions\Games\CallOutAction;
use App\Actions\Games\DrawCardAction;
use App\Actions\Games\PlayCardAction;
use App\Enums\CardColour;
use App\Games\GameRuleViolation;
use App\Models\Game;
use App\Models\GameCard;
use App\Models\GamePlayer;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component {
    #[Locked]
    public int $gameId;

    public ?int $wildCardId = null;

    public string $message = '';

    public function mount(Game $game): void
    {
        $this->authorize('view', $game);

        $this->gameId = $game->id;
    }

    public function play(int $cardId, PlayCardAction $playCard): void
    {
        $card = $this->hand->firstWhere('id', $cardId);

        if ($card?->type->kind->isWild() && $this->myTurn) {
            $this->wildCardId = $cardId;

            return;
        }

        $this->attempt(fn (Game $game) => $playCard->execute($game, auth()->user(), $cardId));
    }

    public function chooseColour(string $colour, PlayCardAction $playCard): void
    {
        $cardId = (int) $this->wildCardId;
        $this->wildCardId = null;

        $this->attempt(fn (Game $game) => $playCard->execute($game, auth()->user(), $cardId, CardColour::tryFrom($colour)));
    }

    public function draw(DrawCardAction $drawCard): void
    {
        $this->wildCardId = null;

        $this->attempt(fn (Game $game) => $drawCard->execute($game, auth()->user()));
    }

    public function callLast(CallLastAction $callLast): void
    {
        $this->attempt(fn (Game $game) => $callLast->execute($game, auth()->user()));
    }

    public function callOut(int $playerId, CallOutAction $callOut): void
    {
        $this->attempt(fn (Game $game) => $callOut->execute($game, auth()->user(), $playerId));
    }

    /** Null once the host closed the table. */
    #[Computed]
    public function game(): ?Game
    {
        return Game::with(['group', 'host', 'winner'])->find($this->gameId);
    }

    #[Computed]
    public function players(): Collection
    {
        return $this->game->players()->with('user')->withCount('cards')->get();
    }

    #[Computed]
    public function me(): ?GamePlayer
    {
        return $this->game->playerFor(auth()->user());
    }

    #[Computed]
    public function hand(): Collection
    {
        return $this->me->cards()->with('type')->orderBy('card_type_id')->get();
    }

    #[Computed]
    public function myTurn(): bool
    {
        return $this->game->isPlaying() && $this->me->seat === $this->game->turn_seat;
    }

    #[Computed]
    public function topCard(): ?GameCard
    {
        return $this->game->topCard();
    }

    public function isPlayable(GameCard $card): bool
    {
        return $this->myTurn && $card->fitsOn($this->game);
    }

    /** @param Closure(Game): void $move */
    protected function attempt(Closure $move): void
    {
        $this->message = '';

        if ($this->game === null) {
            return;
        }

        $this->authorize('view', $this->game);

        try {
            $move($this->game);
        } catch (GameRuleViolation $violation) {
            $this->message = $violation->getMessage();
        }

        unset($this->game, $this->players, $this->me, $this->hand, $this->myTurn, $this->topCard);
    }
};
?>

<div class="mt-4">
    @if ($this->game === null)
        <flux:text>{{ __('The table is closed.') }}</flux:text>
    @elsecannot('view', $this->game)
        <flux:text>{{ __('You are not at this table.') }}</flux:text>
    @else
        @unless ($this->game->isFinished())
            <span wire:poll.1500ms></span>
        @endunless

        @error('game')
            <flux:text class="mb-3 !text-signal" role="alert">{{ $message }}</flux:text>
        @enderror

        <p class="mb-3 min-h-5 text-sm text-signal" role="alert">{{ $this->message }}</p>

        @if ($this->game->isWaiting())
            <flux:heading size="lg" level="2" class="font-display">{{ __('At the table') }}</flux:heading>

            <ul class="mt-3 space-y-2">
                @foreach ($this->players as $player)
                    <li wire:key="player-{{ $player->id }}" class="flex items-center gap-3">
                        <x-user-avatar :user="$player->user" />
                        <span>{{ $player->user->is(auth()->user()) ? __('You') : $player->user->name }}</span>
                    </li>
                @endforeach
            </ul>

            @can('start', $this->game)
                <form method="POST" action="{{ route('games.start', $this->game) }}" class="mt-6">
                    @csrf
                    <flux:button type="submit" variant="primary" icon="play" class="w-full" :disabled="$this->players->count() < App\Models\Game::$minimumPlayers">{{ __('Deal the cards') }}</flux:button>
                </form>
                <flux:text class="mt-2 text-sm">{{ __('Friends in this group can join from the group page.') }}</flux:text>
            @else
                <flux:text class="mt-6">{{ __('Waiting for :name to deal.', ['name' => $this->game->host->name]) }}</flux:text>
            @endcan
        @else
            @if ($this->game->isFinished())
                <div class="card p-6 text-center">
                    <p class="font-display text-2xl">
                        {{ $this->game->winner?->is(auth()->user()) ? __('You win!') : __(':name wins!', ['name' => $this->game->winner?->name ?? __('Someone who left')]) }}
                    </p>
                    <flux:button class="mt-4" :href="route('groups.show', $this->game->group)" wire:navigate>{{ __('Back to the group') }}</flux:button>
                </div>
            @endif

            <ul class="mt-4 grid grid-cols-2 gap-2">
                @foreach ($this->players as $player)
                    <li wire:key="player-{{ $player->id }}" @class(['card flex items-center gap-2 p-2', 'ring-2 ring-signal' => $player->seat === $this->game->turn_seat])>
                        <x-user-avatar :user="$player->user" />
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-sm font-semibold">{{ $player->user->is(auth()->user()) ? __('You') : Str::before($player->user->name, ' ') }}</span>
                            <span class="block text-xs">{{ trans_choice(':count card|:count cards', $player->cards_count) }}</span>
                            @if ($player->called_last)
                                <span class="stamp mt-1">{{ __('Last!') }}</span>
                            @endif
                        </span>
                        @if ($this->game->isPlaying() && $player->isNot($this->me) && $this->game->mayBeCalledOut($player))
                            <flux:button size="xs" wire:click="callOut({{ $player->id }})">{{ __('Call out') }}</flux:button>
                        @endif
                    </li>
                @endforeach
            </ul>

            @if ($this->game->isPlaying())
                <p class="mt-6 text-center font-display text-lg" role="status">
                    {{ $this->myTurn ? __('Your turn') : __(':name\'s turn', ['name' => Str::before($this->game->turnPlayer()?->user->name ?? '', ' ')]) }}
                </p>

                <div class="mt-3 flex items-center justify-center gap-6">
                    <button type="button" wire:click="draw" wire:loading.attr="disabled" @disabled(! $this->myTurn) class="flex aspect-[3/4] w-16 items-center justify-center rounded-lg border-2 border-dashed border-current text-xs font-semibold disabled:opacity-50">
                        {{ __('Draw') }}
                    </button>
                    <div class="flex flex-col items-center gap-1">
                        <x-games.card :type="$this->topCard->type" />
                        @if ($this->game->chosen_colour)
                            <span class="chip">{{ $this->game->chosen_colour->label() }}</span>
                        @endif
                    </div>
                </div>

                @if ($this->wildCardId)
                    <fieldset class="card mt-4 p-3">
                        <legend class="sr-only">{{ __('Pick a colour') }}</legend>
                        <div class="grid grid-cols-4 gap-2">
                            @foreach (App\Enums\CardColour::cases() as $colour)
                                <flux:button wire:click="chooseColour('{{ $colour->value }}')">{{ $colour->label() }}</flux:button>
                            @endforeach
                        </div>
                    </fieldset>
                @endif

                @if ($this->game->mayCallLast($this->me))
                    <flux:button wire:click="callLast" variant="primary" class="mt-4 w-full">{{ __('Last!') }}</flux:button>
                @endif

                <ul class="mt-6 flex flex-wrap justify-center gap-2" aria-label="{{ __('Your cards') }}">
                    @foreach ($this->hand as $card)
                        <li wire:key="card-{{ $card->id }}">
                            <button type="button" wire:click="play({{ $card->id }})" wire:loading.attr="disabled" @disabled(! $this->isPlayable($card)) @class(['rounded-lg transition-transform', '-translate-y-2' => $this->isPlayable($card), 'opacity-60' => $this->myTurn && ! $this->isPlayable($card)])>
                                <x-games.card :type="$card->type" />
                            </button>
                        </li>
                    @endforeach
                </ul>
            @endif
        @endif

        @can('delete', $this->game)
            @unless ($this->game->isFinished())
                <form method="POST" action="{{ route('games.destroy', $this->game) }}" class="mt-8">
                    @csrf
                    @method('DELETE')
                    <flux:button type="submit" variant="ghost" icon="x-mark">{{ __('Close the table') }}</flux:button>
                </form>
            @endunless
        @endcan
    @endif
</div>
