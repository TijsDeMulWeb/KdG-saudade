<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="page min-h-dvh font-sans text-brand-950 antialiased dark:text-pulp">
        <header class="dark sticky top-0 z-20 bg-brand-800 pt-[env(safe-area-inset-top)] text-pulp shadow-[0_3px_0_var(--color-brand-950)]">
            <div class="mx-auto flex h-16 max-w-2xl items-center justify-between px-4">
                <x-app-logo :href="route('dashboard')" wire:navigate />

                <div class="flex items-center gap-2">
                    <x-invite.bell />
                    <x-user-menu />
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-2xl px-4 pt-6 pb-[calc(6rem+env(safe-area-inset-bottom))]">
            {{ $slot }}
        </main>

        <nav aria-label="{{ __('Main') }}" class="fixed inset-x-0 bottom-0 z-20 bg-pulp pb-[env(safe-area-inset-bottom)] shadow-[0_-3px_12px_-4px_rgb(0_0_0/0.35)]">
            <div class="mx-auto flex max-w-2xl">
                <x-bottom-nav-item :href="route('app.index')" :current="request()->routeIs('app.*')">
                    {{ __('Home') }}
                </x-bottom-nav-item>
                <x-bottom-nav-item :href="route('groups.index')" :current="request()->routeIs('groups.*')">
                    {{ __('Groups') }}
                </x-bottom-nav-item>
                <x-bottom-nav-item :href="route('map.index')" :current="request()->routeIs('map.*')">
                    {{ __('Map') }}
                </x-bottom-nav-item>
                <x-bottom-nav-item :href="route('people.search')" :current="request()->routeIs('people.search')">
                    {{ __('Search') }}
                </x-bottom-nav-item>
                <x-bottom-nav-item
                    :href="route('people.index')"
                    :current="request()->routeIs('people.index') || (request()->routeIs('people.show') && ! request()->is(auth()->user()->username))"
                    :count="auth()->user()->receivedFollows()->pending()->count()"
                >
                    {{ __('People') }}
                </x-bottom-nav-item>
                <x-bottom-nav-item
                    :href="route('people.show', auth()->user()->username)"
                    :current="request()->routeIs('profile.*', 'security.*', 'appearance.*') || request()->is(auth()->user()->username)"
                >
                    {{ __('Profile') }}
                </x-bottom-nav-item>
            </div>
        </nav>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
