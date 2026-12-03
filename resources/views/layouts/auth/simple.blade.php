<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-svh bg-brand-50 font-sans antialiased dark:bg-zinc-900">
        <div class="flex min-h-svh flex-col items-center justify-center gap-6 p-4 md:p-10">
            <x-app-logo :href="route('home')" wire:navigate />

            <div class="w-full max-w-sm rounded-2xl border border-brand-100 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-800">
                <div class="flex flex-col gap-6">
                    {{ $slot }}
                </div>
            </div>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
