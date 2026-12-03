@props(['date'])

<span class="text-xs leading-tight">
    <span class="block font-medium">{{ Illuminate\Support\Carbon::parse($date)->isToday() ? __('Today') : Illuminate\Support\Carbon::parse($date)->format('D') }}</span>
    <span class="text-zinc-500">{{ Illuminate\Support\Carbon::parse($date)->format('j M') }}</span>
</span>
