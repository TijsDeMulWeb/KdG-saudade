@props(['action', 'label', 'icon' => 'map-pin'])

{{-- Sends the form only after the browser told us where the player is. --}}
<form
    method="POST"
    action="{{ $action }}"
    x-data="locationGate(@js([
        'denied' => __('Allow location access to play together.'),
        'unavailable' => __('We couldn\'t find your location. Try again, preferably near a window.'),
    ]))"
    x-on:submit.prevent="send"
    {{ $attributes }}
>
    @csrf
    <input type="hidden" name="latitude">
    <input type="hidden" name="longitude">
    <input type="hidden" name="accuracy">

    <flux:button type="submit" variant="primary" :icon="$icon" class="w-full" x-bind:disabled="busy">
        {{ $label }}
    </flux:button>

    <flux:text x-show="busy" x-cloak class="mt-2 text-sm" role="status">{{ __('Looking up your location...') }}</flux:text>
    <flux:text x-show="error" x-text="error" x-cloak class="mt-2 text-sm !text-signal" role="alert"></flux:text>
</form>
