<x-layouts::app :title="__('Own plan')">
    <flux:heading size="xl" level="1" class="font-display">{{ __('Own plan with :group', ['group' => $group->name]) }}</flux:heading>

    <form method="POST" action="{{ route('invites.store', $group) }}" class="mt-6 space-y-5">
        @csrf

        <flux:input name="title" :label="__('What')" :value="old('title')" maxlength="100" required />

        <flux:select name="venue_id" :label="__('Venue on Saudade (optional)')">
            <flux:select.option value="">{{ __('Somewhere else') }}</flux:select.option>
            @foreach ($venues as $venue)
                <flux:select.option :value="$venue->id" :selected="(int) old('venue_id') === $venue->id">{{ $venue->name }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:input name="location" :label="__('Where, if somewhere else')" :value="old('location')" maxlength="160" />

        <flux:input type="datetime-local" name="starts_at" :label="__('Starts')" :value="old('starts_at')" required />
        <flux:input type="datetime-local" name="ends_at" :label="__('Ends')" :value="old('ends_at')" required />

        <flux:textarea name="note" :label="__('Note (optional)')" rows="3" maxlength="500">{{ old('note') }}</flux:textarea>

        <fieldset>
            <legend class="text-sm font-medium">{{ __('Who') }}</legend>

            <div class="mt-2 space-y-2">
                @foreach ($guests as $guest)
                    <label class="flex items-center gap-3">
                        <input type="checkbox" name="guests[]" value="{{ $guest->id }}" class="size-5 rounded accent-accent" @checked(in_array($guest->id, old('guests', $guests->modelKeys())))>
                        <span>{{ $guest->name }}</span>
                    </label>
                @endforeach
            </div>

            <flux:error name="guests" />
        </fieldset>

        <flux:button type="submit" variant="primary" icon="paper-airplane" class="w-full">{{ __('Send invites') }}</flux:button>
    </form>
</x-layouts::app>
