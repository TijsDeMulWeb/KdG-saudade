<a {{ $attributes->class('flex items-center gap-2') }}>
    <span class="flex size-9 items-center justify-center rounded-lg bg-brand-700 text-white">
        <x-app-logo-icon class="size-7" />
    </span>
    <span class="font-display text-xl font-bold text-brand-800 dark:text-white">{{ config('app.name') }}</span>
</a>
