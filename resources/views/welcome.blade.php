<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-svh bg-brand-800 font-sans text-white antialiased">
        <div class="mx-auto flex min-h-svh max-w-5xl flex-col px-4 pt-[env(safe-area-inset-top)] pb-[env(safe-area-inset-bottom)] sm:px-8">
            <header class="flex h-20 items-center gap-3">
                <x-app-logo-icon class="size-10" />
                <span class="font-display text-2xl font-bold">{{ config('app.name') }}</span>
            </header>

            <main class="flex flex-1 flex-col justify-center py-12">
                <h1 class="max-w-3xl font-display text-4xl font-bold text-balance sm:text-6xl">
                    {{ __('Saudade helps friends find time to meet.') }}
                </h1>
                <p class="mt-6 max-w-xl text-lg text-brand-100">
                    {{ __('It checks when your friends are free, learns what you like and suggests a time, a place and a group.') }}
                </p>

                <div class="mt-10 flex flex-col gap-3 sm:flex-row">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-xl bg-white px-6 py-3 text-center font-semibold text-brand-800 hover:bg-brand-100">
                            {{ __('Open Saudade') }}
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="rounded-xl bg-white px-6 py-3 text-center font-semibold text-brand-800 hover:bg-brand-100">
                            {{ __('Create an account') }}
                        </a>
                        <a href="{{ route('login') }}" class="rounded-xl border border-brand-300 px-6 py-3 text-center font-semibold hover:bg-brand-700">
                            {{ __('Log in') }}
                        </a>
                    @endauth
                </div>

                <p class="mt-16 max-w-xl border-t border-brand-600 pt-6 text-brand-100">
                    {{ __('Run a café or venue, or organise events? Register as a venue and reach groups who are about to make plans.') }}
                </p>
            </main>

            <footer class="py-6 text-sm text-brand-200">
                {{ __('Where making plans is as fun as living them.') }}
            </footer>
        </div>
    </body>
</html>
