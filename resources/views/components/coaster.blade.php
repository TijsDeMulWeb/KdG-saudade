@props([
    'id',
    'day',
    'time',
    'place',
    'count' => 0,
    'ring' => null,
])

{{-- A plan that is on, written on a beer coaster. It is always pulp, also in dark mode. --}}
<div {{ $attributes->class('@container relative mx-auto aspect-square w-full max-w-72 rounded-full bg-pulp text-brand-800 shadow-[0_4px_0_#bfbcb0,0_18px_24px_-8px_rgb(0_0_0/0.45)]') }}>
    <svg viewBox="0 0 320 320" class="absolute inset-0 size-full" aria-hidden="true">
        <circle cx="160" cy="160" r="146" fill="none" stroke="currentColor" stroke-width="7" />
        <circle cx="160" cy="160" r="136" fill="none" stroke="currentColor" stroke-width="1.5" />
        <path id="coaster-top-{{ $id }}" d="M 48 160 A 112 112 0 0 1 272 160" fill="none" />
        <path id="coaster-bottom-{{ $id }}" d="M 37 160 A 123 123 0 0 0 283 160" fill="none" />
        <text class="fill-signal font-display" font-size="29" letter-spacing="3">
            <textPath href="#coaster-top-{{ $id }}" startOffset="50%" text-anchor="middle">SAUDADE</textPath>
        </text>
        <text class="fill-brand-800 font-display" font-size="14" letter-spacing="1.5">
            <textPath href="#coaster-bottom-{{ $id }}" startOffset="50%" text-anchor="middle">{{ Str::upper(Str::limit($ring ?? __('Same table, sooner'), 26)) }}</textPath>
        </text>
        <circle cx="226" cy="214" r="58" fill="none" stroke="#7d5a22" stroke-width="5" opacity="0.14" />
    </svg>

    <div class="absolute inset-[19%] flex -rotate-4 flex-col items-center justify-center text-center font-hand text-ballpoint [-webkit-text-stroke:0.4px_currentColor]">
        <span class="text-[11cqw] leading-tight">{{ $day }}</span>
        <span class="text-[15cqw] leading-none">{{ $time }}</span>
        <span class="mt-1 line-clamp-2 text-[7cqw] leading-tight">{{ $place }}</span>
        @if ($count > 0)
            <x-tally :count="$count" class="mt-1 h-[8cqw]!" />
        @endif
    </div>
</div>
