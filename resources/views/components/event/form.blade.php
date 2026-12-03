@props(['event', 'venue', 'categories'])

<flux:input name="title" :label="__('Title')" :value="old('title', $event->title)" required maxlength="80" />

<flux:select name="category_id" :label="__('Category')" required>
    @foreach ($categories as $category)
        <flux:select.option :value="$category->id" :selected="(int) old('category_id', $event->category_id) === $category->id">{{ __($category->name) }}</flux:select.option>
    @endforeach
</flux:select>

<flux:textarea name="description" :label="__('Description')" maxlength="1000">{{ old('description', $event->description) }}</flux:textarea>

<div class="grid gap-3 sm:grid-cols-2">
    <flux:input type="datetime-local" name="starts_at" :label="__('Starts')" :value="old('starts_at', $event->starts_at?->format('Y-m-d\TH:i'))" required />
    <flux:input type="datetime-local" name="ends_at" :label="__('Ends')" :value="old('ends_at', $event->ends_at?->format('Y-m-d\TH:i'))" required />
    <flux:input type="number" name="price" :label="__('Price in euro (0 is free)')" :value="old('price', $event->price_in_cents === null ? '0' : $event->price_in_cents / 100)" min="0" max="1000" step="0.01" required />
    <flux:input type="number" name="capacity" :label="__('Places')" :value="old('capacity', $event->capacity)" min="1" max="10000" required />
</div>

@can('offerGroupDeals', $venue)
    <flux:input name="group_offer" :label="__('Group offer')" :value="old('group_offer', $event->group_offer)" maxlength="120" :placeholder="__('4+ people: free bitterballen')" />
@else
    <flux:callout icon="lock-closed">
        <flux:callout.text>
            {{ __('Group offers are part of the Plus plan.') }}
            <flux:link :href="route('plans.index')" wire:navigate>{{ __('See plans') }}</flux:link>
        </flux:callout.text>
    </flux:callout>
    <flux:error name="group_offer" />
@endcan
