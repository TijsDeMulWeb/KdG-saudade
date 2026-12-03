@props([
    'icon',
    'current' => false,
    'count' => 0,
])

<a
    {{ $attributes->class([
        'flex min-h-16 flex-1 flex-col items-center justify-center gap-1 text-xs font-medium',
        'text-brand-700 dark:text-brand-300' => $current,
        'text-zinc-500 dark:text-zinc-400' => ! $current,
    ]) }}
    @if($current) aria-current="page" @endif
    wire:navigate
>
    <span class="relative">
        <flux:icon :name="$icon" :variant="$current ? 'solid' : 'outline'" class="size-6" />

        @if($count)
            <span class="absolute -top-1 -right-3 min-w-5 rounded-full bg-red-600 px-1.5 text-center text-xs leading-5 font-semibold text-white">
                {{ $count }}<span class="sr-only"> {{ __('new') }}</span>
            </span>
        @endif
    </span>
    {{ $slot }}
</a>
