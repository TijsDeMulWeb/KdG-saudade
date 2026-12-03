<x-layouts::app :title="__('Notifications')">
    <flux:heading size="xl" level="1" class="font-display">{{ __('Notifications') }}</flux:heading>

    <ul class="mt-4 space-y-3">
        @forelse ($notifications as $notification)
            <li @class([
                'rounded-2xl border p-4 dark:border-zinc-700',
                'bg-brand-100 dark:bg-zinc-700' => $notification->unread(),
                'bg-white dark:bg-zinc-800' => $notification->read(),
            ])>
                @if (isset($notification->data['invite_id']))
                    <a href="{{ route('invites.show', $notification->data['invite_id']) }}" class="block" wire:navigate>
                        <span class="block font-medium">{{ $notification->data['message'] }}</span>
                        <span class="block text-sm text-zinc-500">{{ $notification->created_at->diffForHumans() }}</span>
                    </a>
                @else
                    <span class="block font-medium">{{ $notification->data['message'] }}</span>
                    <span class="block text-sm text-zinc-500">{{ $notification->created_at->diffForHumans() }}</span>
                @endif
            </li>
        @empty
            <li><flux:text>{{ __('Nothing yet.') }}</flux:text></li>
        @endforelse
    </ul>
</x-layouts::app>
