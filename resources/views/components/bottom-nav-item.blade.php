@props([
    'icon',
    'current' => false,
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
    <flux:icon :name="$icon" :variant="$current ? 'solid' : 'outline'" class="size-6" />
    {{ $slot }}
</a>
