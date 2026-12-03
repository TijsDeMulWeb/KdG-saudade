<flux:dropdown position="bottom" align="end">
    <flux:profile :avatar="auth()->user()->avatarUrl()" :initials="auth()->user()->initials()" icon-trailing="chevron-down" circle avatar:class="bg-signal! text-white! font-bold!" data-test="user-menu-button" />

    <flux:menu>
        <div class="px-2 py-1.5">
            <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
            <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
        </div>

        <flux:menu.separator />

        @can('viewAny', App\Models\Plan::class)
            <flux:menu.item :href="route('plans.index')" icon="star" wire:navigate>
                {{ __('Plan: :name', ['name' => auth()->user()->currentPlan()->name]) }}
            </flux:menu.item>
        @endcan

        @if (auth()->user()->can('access admin panel'))
            <flux:menu.item :href="route('filament.admin.pages.dashboard')" icon="shield-check">
                {{ __('Admin panel') }}
            </flux:menu.item>
        @endif

        <flux:menu.item :href="route('profile.edit')" icon="cog-6-tooth" wire:navigate>
            {{ __('Settings') }}
        </flux:menu.item>

        <div class="px-2 py-1.5">
            <x-locale-switcher />
        </div>

        <flux:menu.separator />

        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full cursor-pointer" data-test="logout-button">
                {{ __('Log out') }}
            </flux:menu.item>
        </form>
    </flux:menu>
</flux:dropdown>
