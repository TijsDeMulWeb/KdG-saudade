@props(['title', 'values'])

<figure class="rounded-2xl border bg-white p-4 dark:border-zinc-700 dark:bg-zinc-800">
    <figcaption class="flex items-baseline justify-between gap-2 text-sm">
        <span class="font-medium">{{ $title }}</span>
        <span class="text-zinc-500">{{ __('max :count', ['count' => max([0, ...array_values($values)])]) }}</span>
    </figcaption>

    <div class="mt-3 flex h-28 items-stretch gap-0.5 border-b dark:border-zinc-600" aria-hidden="true">
        @foreach ($values as $date => $value)
            <div class="group relative flex flex-1 items-end" title="{{ Illuminate\Support\Carbon::parse($date)->format('D j M') }}: {{ $value }}">
                <div class="w-full rounded-t bg-brand-600 group-hover:bg-brand-800 dark:bg-brand-400 dark:group-hover:bg-brand-200" style="height: {{ $value / max([1, ...array_values($values)]) * 100 }}%"></div>
            </div>
        @endforeach
    </div>

    <div class="mt-1 flex justify-between text-xs text-zinc-500" aria-hidden="true">
        <span>{{ Illuminate\Support\Carbon::parse(array_key_first($values))->format('j M') }}</span>
        <span>{{ Illuminate\Support\Carbon::parse(array_key_last($values))->format('j M') }}</span>
    </div>

    <table class="sr-only">
        <caption>{{ $title }}</caption>
        @foreach ($values as $date => $value)
            <tr><th scope="row">{{ Illuminate\Support\Carbon::parse($date)->format('D j M') }}</th><td>{{ $value }}</td></tr>
        @endforeach
    </table>
</figure>
