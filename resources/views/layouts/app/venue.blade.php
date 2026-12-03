<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-dvh bg-brand-50 font-sans antialiased dark:bg-zinc-900">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-brand-100 bg-white dark:border-zinc-700 dark:bg-zinc-800">
            <flux:sidebar.header>
                <x-app-logo :href="route('dashboard')" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.item icon="chart-bar" :href="route('venueDashboard.index')" :current="request()->routeIs('venueDashboard.*')" wire:navigate>
                    {{ __('Dashboard') }}
                </flux:sidebar.item>
                <flux:sidebar.item icon="calendar-days" :href="route('events.index')" :current="request()->routeIs('events.*')" wire:navigate>
                    {{ __('Events') }}
                </flux:sidebar.item>
                <flux:sidebar.item icon="building-storefront" :href="route('venues.edit')" :current="request()->routeIs('venues.*')" wire:navigate>
                    {{ __('Venue profile') }}
                </flux:sidebar.item>
                <flux:sidebar.item icon="star" :href="route('plans.index')" :current="request()->routeIs('plans.*')" wire:navigate>
                    {{ __('Plan') }}
                </flux:sidebar.item>
                <flux:sidebar.item icon="cog-6-tooth" :href="route('profile.edit')" :current="request()->routeIs('profile.*', 'security.*', 'appearance.*')" wire:navigate>
                    {{ __('Settings') }}
                </flux:sidebar.item>
            </flux:sidebar.nav>

            <flux:spacer />

            <div class="hidden lg:block">
                <x-user-menu />
            </div>
        </flux:sidebar>

        <flux:header class="lg:hidden">
            <flux:sidebar.toggle icon="bars-2" inset="left" />
            <flux:spacer />
            <x-user-menu />
        </flux:header>

        <flux:main>
            <div class="mx-auto max-w-6xl">
                {{ $slot }}
            </div>
        </flux:main>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
