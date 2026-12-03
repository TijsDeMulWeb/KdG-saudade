@props([
    'current' => false,
    'count' => 0,
])

<a
    {{ $attributes->class([
        'flex min-h-14 flex-1 items-center justify-center text-[0.8125rem]',
        'font-bold text-brand-800 shadow-[inset_0_4px_0_var(--color-signal)]' => $current,
        'font-semibold text-brand-800/70' => ! $current,
    ]) }}
    @if($current) aria-current="page" @endif
    wire:navigate
>
    <span class="relative">
        {{ $slot }}

        @if($count)
            <span class="absolute -top-3 -right-3 min-w-5 rounded-full bg-signal px-1.5 text-center text-xs leading-5 font-bold text-white">
                {{ $count }}<span class="sr-only"> {{ __('new') }}</span>
            </span>
        @endif
    </span>
</a>
