@props(['type'])

{{-- A card is a small square coaster. The colour is also written out, so it never depends on sight alone. --}}
<span {{ $attributes->class([
    'flex aspect-[3/4] w-16 flex-col items-center justify-between rounded-lg border-2 border-pulp p-1.5 text-pulp shadow-md',
    'bg-signal' => $type->colour === App\Enums\CardColour::Red,
    'bg-brand-600' => $type->colour === App\Enums\CardColour::Teal,
    'bg-[#8a5a12]' => $type->colour === App\Enums\CardColour::Ochre,
    'bg-ballpoint' => $type->colour === App\Enums\CardColour::Blue,
    'bg-brand-950' => $type->colour === null,
]) }}>
    <span class="text-[0.625rem] font-semibold" aria-hidden="true">{{ $type->colour?->label() ?? __('Any') }}</span>
    <span class="flex size-10 items-center justify-center rounded-full border-2 border-current font-display text-xl" aria-hidden="true">{{ $type->symbol() }}</span>
    <span class="text-[0.625rem]" aria-hidden="true">viltje</span>
    <span class="sr-only">{{ $type->label() }}</span>
</span>
