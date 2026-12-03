@can('viewVenueDashboard', App\Models\User::class)
    <x-layouts::app.venue :title="$title ?? null">
        {{ $slot }}
    </x-layouts::app.venue>
@else
    <x-layouts::app.mobile :title="$title ?? null">
        {{ $slot }}
    </x-layouts::app.mobile>
@endcan
