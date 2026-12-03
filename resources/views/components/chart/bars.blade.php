@props(['title', 'values'])

<figure class="rounded-2xl border bg-white p-4 dark:border-zinc-700 dark:bg-zinc-800">
    <figcaption class="text-sm font-medium">{{ $title }}</figcaption>

    <dl class="mt-3 space-y-2 text-sm">
        @foreach ($values as $label => $value)
            <div class="grid grid-cols-[6rem_1fr_2.5rem] items-center gap-2">
                <dt class="text-zinc-500">{{ $label }}</dt>
                <div class="h-3" aria-hidden="true">
                    <div class="h-full rounded-e bg-brand-600 dark:bg-brand-400" style="width: {{ $value / max([1, ...array_values($values)]) * 100 }}%"></div>
                </div>
                <dd class="text-end tabular-nums">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>
</figure>
