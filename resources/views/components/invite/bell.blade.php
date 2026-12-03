<a href="{{ route('notifications.index') }}" class="relative flex size-10 items-center justify-center rounded-full" data-test="notification-bell" wire:navigate>
    <flux:icon.bell class="size-6" />
    <span class="sr-only">{{ __('Notifications') }}</span>

    @if ($unread = auth()->user()->unreadNotifications()->count())
        <span class="absolute -top-0.5 -right-0.5 flex min-w-5 items-center justify-center rounded-full bg-red-600 px-1 text-xs font-medium text-white">
            {{ $unread > 9 ? '9+' : $unread }}<span class="sr-only"> {{ __('new') }}</span>
        </span>
    @endif
</a>
