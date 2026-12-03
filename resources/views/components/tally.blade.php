@props(['count'])

{{-- Strokes as scratched on a coaster: four upright, the fifth across. --}}
<svg {{ $attributes->class('h-6 fill-none stroke-current') }} viewBox="0 0 {{ max(1, (int) ceil(min($count, 15) / 5)) * 40 }} 28" stroke-width="2.6" stroke-linecap="round" role="img" aria-label="{{ __(':count coming', ['count' => $count]) }}">
    @for ($stroke = 0; $stroke < min($count, 15); $stroke++)
        @if ($stroke % 5 === 4)
            <path d="M {{ intdiv($stroke, 5) * 40 + 2 }} 21 l 32 -13" />
        @else
            <path d="M {{ intdiv($stroke, 5) * 40 + 6 + ($stroke % 5) * 8 }} {{ 4 + $stroke % 2 }} q {{ 2 - $stroke % 3 }} 11 {{ ($stroke % 2) * 2 - 1 }} 21" />
        @endif
    @endfor
</svg>
