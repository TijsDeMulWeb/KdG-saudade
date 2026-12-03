@props(['latitude' => null, 'longitude' => null, 'hint'])

<div x-data="locationPicker(@js($latitude), @js($longitude))">
    <span class="text-sm font-medium">{{ __('Location') }}</span>
    <flux:text class="mt-1">{{ $hint }}</flux:text>

    <div x-ref="map" wire:ignore class="isolate mt-2 h-72 rounded-2xl border bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800"></div>

    <div class="mt-3 grid grid-cols-2 gap-3">
        <flux:input name="latitude" :label="__('Latitude')" x-model="latitude" inputmode="decimal" required />
        <flux:input name="longitude" :label="__('Longitude')" x-model="longitude" inputmode="decimal" required />
    </div>
</div>
