@props(['venue', 'categories'])

<flux:input name="name" :label="__('Name')" :value="old('name', $venue->name)" required maxlength="80" />
<flux:textarea name="description" :label="__('Description')" required maxlength="1000">{{ old('description', $venue->description) }}</flux:textarea>
<flux:input name="address" :label="__('Address')" :value="old('address', $venue->address)" required maxlength="160" />

<div x-data="locationPicker(@js(old('latitude', $venue->latitude)), @js(old('longitude', $venue->longitude)))">
    <span class="text-sm font-medium">{{ __('Location') }}</span>
    <flux:text class="mt-1">{{ __('Click the map where your entrance is.') }}</flux:text>

    <div x-ref="map" wire:ignore class="isolate mt-2 h-72 rounded-2xl border bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800"></div>

    <div class="mt-3 grid grid-cols-2 gap-3">
        <flux:input name="latitude" :label="__('Latitude')" x-model="latitude" inputmode="decimal" required />
        <flux:input name="longitude" :label="__('Longitude')" x-model="longitude" inputmode="decimal" required />
    </div>
</div>

<fieldset>
    <legend class="text-sm font-medium">{{ __('Categories') }}</legend>
    <flux:error name="categories" />

    <div class="mt-2 flex flex-wrap gap-2">
        @foreach ($categories as $category)
            <label class="flex cursor-pointer items-center gap-2 rounded-full border bg-white px-3 py-2 text-sm has-checked:border-brand-800 has-checked:bg-brand-100 dark:border-zinc-700 dark:bg-zinc-800 dark:has-checked:border-brand-300 dark:has-checked:bg-brand-900">
                <input type="checkbox" name="categories[]" value="{{ $category->id }}" class="accent-brand-800" @checked(in_array($category->id, old('categories', $venue->categories->pluck('id')->all()))) />
                {{ __($category->name) }}
            </label>
        @endforeach
    </div>
</fieldset>
