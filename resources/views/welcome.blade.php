<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="dark page min-h-svh font-sans text-pulp antialiased">
        <div class="mx-auto flex min-h-svh max-w-5xl flex-col px-4 pt-[env(safe-area-inset-top)] pb-[env(safe-area-inset-bottom)] sm:px-8">
            <header class="flex h-20 items-center">
                <x-app-logo :href="route('home')" class="-ms-2 text-white!" />
                <x-locale-switcher class="ms-auto" />
            </header>

            <main class="flex flex-1 flex-col justify-center gap-12 py-8 lg:flex-row lg:items-center">
                <x-coaster id="welcome" :day="now()->next('Thursday')->translatedFormat('l')" time="20:00" place="De Dobbelsteen" :count="4" class="max-w-64 rotate-3 lg:order-last lg:max-w-80" />

                <div class="lg:flex-1">
                <h1 class="max-w-2xl font-display text-4xl leading-tight text-balance sm:text-5xl">
                    {{ __('Saudade helps friends find time to meet.') }}
                </h1>
                <p class="mt-6 max-w-xl text-lg text-brand-100">
                    {{ __('It checks when your friends are free, learns what you like and suggests a time, a place and a group.') }}
                </p>

                <div class="mt-10 flex flex-col gap-3 sm:flex-row">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded bg-signal px-6 py-3 text-center font-bold text-white shadow-[0_3px_0_var(--color-signal-deep)] hover:brightness-110">
                            {{ __('Open Saudade') }}
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="rounded bg-signal px-6 py-3 text-center font-bold text-white shadow-[0_3px_0_var(--color-signal-deep)] hover:brightness-110">
                            {{ __('Create an account') }}
                        </a>
                        <a href="{{ route('login') }}" class="rounded border-2 border-pulp/40 px-6 py-3 text-center font-bold hover:bg-pulp/10">
                            {{ __('Log in') }}
                        </a>
                    @endauth
                </div>

                <p class="mt-12 max-w-xl border-t-2 border-dashed border-brand-600 pt-6 text-brand-100">
                    {{ __('Run a café or venue, or organise events? Register as a venue and reach groups who are about to make plans.') }}
                </p>
                </div>
            </main>

            <footer class="py-6 text-sm text-brand-200">
                {{ __('Where making plans is as fun as living them.') }}
            </footer>
        </div>
    </body>
</html>
