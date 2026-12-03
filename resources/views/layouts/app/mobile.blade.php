<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-dvh bg-brand-50 font-sans text-zinc-900 antialiased dark:bg-zinc-900 dark:text-zinc-100">
        <header class="sticky top-0 z-20 border-b border-brand-100 bg-white pt-[env(safe-area-inset-top)] dark:border-zinc-700 dark:bg-zinc-800">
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

        <nav aria-label="{{ __('Main') }}" class="fixed inset-x-0 bottom-0 z-20 border-t border-brand-100 bg-white pb-[env(safe-area-inset-bottom)] dark:border-zinc-700 dark:bg-zinc-800">
            <div class="mx-auto flex max-w-2xl">
                <x-bottom-nav-item icon="home" :href="route('app.index')" :current="request()->routeIs('app.*')">
                    {{ __('Home') }}
                </x-bottom-nav-item>
                <x-bottom-nav-item icon="user-group" :href="route('groups.index')" :current="request()->routeIs('groups.*')">
                    {{ __('Groups') }}
                </x-bottom-nav-item>
                <x-bottom-nav-item icon="map" :href="route('map.index')" :current="request()->routeIs('map.*')">
                    {{ __('Map') }}
                </x-bottom-nav-item>
                <x-bottom-nav-item icon="magnifying-glass" :href="route('people.search')" :current="request()->routeIs('people.search')">
                    {{ __('Search') }}
                </x-bottom-nav-item>
                <x-bottom-nav-item
                    icon="users"
                    :href="route('people.index')"
                    :current="request()->routeIs('people.index') || (request()->routeIs('people.show') && ! request()->is(auth()->user()->username))"
                    :count="auth()->user()->receivedFollows()->pending()->count()"
                >
                    {{ __('People') }}
                </x-bottom-nav-item>
                <x-bottom-nav-item
                    icon="user-circle"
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
