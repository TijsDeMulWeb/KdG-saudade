<x-layouts::app :title="__('Plans')">
    <x-flash-status />

    <flux:heading size="xl" level="1" class="font-display">{{ __('Plans') }}</flux:heading>

    <ul class="mt-4 space-y-3">
        @forelse ($upcoming as $invite)
            <li><x-invite.card :invite="$invite" /></li>
        @empty
            <li><flux:text>{{ __('Nothing planned yet. Open a group to see suggestions.') }}</flux:text></li>
        @endforelse
    </ul>

    @if ($past->isNotEmpty())
        <section class="mt-8">
            <flux:heading size="lg" level="2" class="font-display">{{ __('Earlier') }}</flux:heading>

            <ul class="mt-3 space-y-3">
                @foreach ($past as $invite)
                    <li><x-invite.card :invite="$invite" /></li>
                @endforeach
            </ul>
        </section>
    @endif
</x-layouts::app>
