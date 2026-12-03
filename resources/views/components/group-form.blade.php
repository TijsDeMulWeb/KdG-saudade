@props([
    'friends',
    'name' => '',
    'selected' => [],
])

<flux:input name="name" :label="__('Group name')" :value="old('name', $name)" required maxlength="50" :placeholder="__('Kot Antwerpen')" />

<fieldset>
    <legend class="text-sm font-medium">{{ __('Friends') }}</legend>
    <flux:text class="mt-1">{{ __('Everyone in a group can see when the others are free.') }}</flux:text>
    <flux:error name="members" />
    <flux:error name="members.*" />

    <ul class="mt-3 flex flex-col gap-2">
        @foreach($friends as $friend)
            <li>
                <label class="flex min-h-14 cursor-pointer items-center gap-3 rounded-2xl border border-brand-100 bg-white p-3 has-checked:border-brand-800 dark:border-zinc-700 dark:bg-zinc-800 dark:has-checked:border-brand-300">
                    <x-user-avatar :user="$friend" />
                    <span class="min-w-0 flex-1 truncate font-medium">{{ $friend->name }}</span>
                    <input type="checkbox" name="members[]" value="{{ $friend->id }}" class="size-5 accent-brand-800" @checked(in_array($friend->id, old('members', $selected))) />
                </label>
            </li>
        @endforeach
    </ul>
</fieldset>
