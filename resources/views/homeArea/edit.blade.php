<x-layouts::app :title="__('Home area')">
    <x-flash-status />

    <section class="w-full">
        @include('partials.settings-heading')

        <x-pages::settings.layout :heading="__('Home area')" :subheading="__('Used to suggest places close by. We store it roughly (about a kilometre) and nobody else gets to see it.')">
            <form method="POST" action="{{ route('homeArea.update') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <x-location-picker :latitude="old('latitude', $user->home_latitude)" :longitude="old('longitude', $user->home_longitude)" :hint="__('Click roughly where you live.')" />
                <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
            </form>

            @if ($user->homeArea())
                <form method="POST" action="{{ route('homeArea.destroy') }}" class="mt-4">
                    @csrf
                    @method('DELETE')
                    <flux:button type="submit" variant="ghost" icon="trash">{{ __('Remove my home area') }}</flux:button>
                </form>
            @endif
        </x-pages::settings.layout>
    </section>
</x-layouts::app>
