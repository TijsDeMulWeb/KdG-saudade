@props(['slots'])

<div class="grid grid-cols-[4.5rem_repeat(3,1fr)] gap-1 text-center text-xs font-medium text-zinc-500">
    <span></span>

    @foreach ($slots as $slot)
        <span>
            {{ __($slot->name) }}
            <span class="block font-normal">{{ $slot->starts_at_hour }}-{{ $slot->ends_at_hour }}h</span>
        </span>
    @endforeach
</div>
