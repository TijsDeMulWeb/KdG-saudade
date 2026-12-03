<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="page min-h-svh font-sans antialiased">
        <div class="flex min-h-svh flex-col items-center justify-center gap-6 p-4 md:p-10">
            <x-app-logo :href="route('home')" wire:navigate />

            <div class="w-full max-w-sm card p-6">
                <div class="flex flex-col gap-6">
                    {{ $slot }}
                </div>
            </div>
        </div>

        <div class="fixed top-4 right-4">
            <x-locale-switcher />
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
