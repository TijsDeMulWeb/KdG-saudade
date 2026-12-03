<?php

use App\Actions\Profile\UpdateAvatarAction;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

new #[Title('Profile settings')] class extends Component {
    use ProfileValidationRules;
    use WithFileUploads;

    public string $name = '';
    public string $email = '';

    public string $username = '';

    public bool $isPrivate = true;

    public string $bio = '';

    public string $birthYear = '';

    public ?TemporaryUploadedFile $photo = null;

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
        $this->username = Auth::user()->username ?? '';
        $this->isPrivate = Auth::user()->is_private;
        $this->bio = Auth::user()->bio ?? '';
        $this->birthYear = (string) Auth::user()->birth_year;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(UpdateAvatarAction $updateAvatar): void
    {
        $user = Auth::user();

        if (config('fortify.lowercase_usernames')) {
            $this->email = Str::lower($this->email);
        }

        $rules = $this->profileRules($user->id);

        if ($this->usesUsername) {
            $this->username = Str::lower($this->username);

            $rules['username'] = $this->usernameRules($user->id);
            $rules['bio'] = $this->bioRules();
            $rules['photo'] = $this->photoRules();
            $rules['birthYear'] = $this->birthYearRules();
        }

        $validated = $this->validate($rules);

        $user->fill(collect($validated)->except(['photo', 'birthYear'])->all());

        if ($this->usesUsername) {
            $user->is_private = $this->isPrivate;
            $user->birth_year = $this->birthYear === '' ? null : (int) $this->birthYear;
        }

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($this->usesUsername) {
            if ($this->photo) {
                $updateAvatar->execute($user, $this->photo);

                $this->reset('photo');
            }
        }

        if (! $user->is_private) {
            $user->receivedFollows()->pending()->update(['accepted_at' => now()]);
        }

        Flux::toast(variant: 'success', text: __('Profile updated.'));
    }

    public function updatedPhoto(): void
    {
        $this->validateOnly('photo', ['photo' => $this->photoRules()]);
    }

    public function removePhoto(): void
    {
        $user = Auth::user();

        $this->reset('photo');

        if (! $user->avatar_path) {
            return;
        }

        Storage::disk('public')->delete($user->avatar_path);

        $user->update(['avatar_path' => null]);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    #[Computed]
    public function usesUsername(): bool
    {
        return Auth::user()->can('viewApp', User::class);
    }

    #[Computed]
    public function hasUnverifiedEmail(): bool
    {
        return Auth::user() instanceof MustVerifyEmail && ! Auth::user()->hasVerifiedEmail();
    }

    #[Computed]
    public function showDeleteUser(): bool
    {
        return ! Auth::user() instanceof MustVerifyEmail
            || (Auth::user() instanceof MustVerifyEmail && Auth::user()->hasVerifiedEmail());
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">{{ __('Profile settings') }}</flux:heading>

    <x-pages::settings.layout :heading="__('Profile')" :subheading="__('How others see you')">
        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            @if ($this->usesUsername)
                <div class="flex items-center gap-4">
                    @if ($photo && ! $errors->has('photo'))
                        <flux:avatar size="xl" :src="$photo->temporaryUrl()" :alt="__('New profile photo')" />
                    @else
                        <x-user-avatar :user="auth()->user()" size="xl" />
                    @endif

                    <div class="min-w-0 flex-1">
                        <flux:input type="file" wire:model="photo" accept="image/jpeg,image/png,image/webp" :label="__('Profile photo')" />
                        <flux:text class="mt-1" wire:loading wire:target="photo">{{ __('Uploading...') }}</flux:text>

                        @if (auth()->user()->avatar_path)
                            <flux:button size="sm" variant="ghost" class="mt-2" wire:click="removePhoto">{{ __('Remove photo') }}</flux:button>
                        @endif
                    </div>
                </div>
            @endif

            <flux:input wire:model="name" :label="__('Name')" type="text" required autofocus autocomplete="name" />

            @if ($this->usesUsername)
                <flux:input wire:model="username" :label="__('Username')" type="text" required autocapitalize="none" />

                <flux:textarea wire:model="bio" :label="__('Bio')" rows="3" maxlength="160" :placeholder="__('What do you like doing with friends?')" />

                <flux:input wire:model="birthYear" :label="__('Birth year (optional)')" inputmode="numeric" maxlength="4" :description="__('Never shown to anyone. Venues only see totals per age group.')" />

                <flux:switch
                    wire:model="isPrivate"
                    :label="__('Private account')"
                    :description="__('You approve who follows you. Turning this off also approves waiting requests.')"
                />
            @endif

            <div>
                <flux:input wire:model="email" :label="__('Email')" type="email" required autocomplete="email" />

                @if ($this->hasUnverifiedEmail)
                    <div>
                        <flux:text class="mt-4">
                            {{ __('Your email address is unverified.') }}

                            <flux:link class="text-sm cursor-pointer" wire:click.prevent="resendVerificationNotification">
                                {{ __('Click here to re-send the verification email.') }}
                            </flux:link>
                        </flux:text>

                        @if (session('status') === 'verification-link-sent')
                            <flux:text class="mt-2 font-medium !dark:text-green-400 !text-green-600">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </flux:text>
                        @endif
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <flux:button variant="primary" type="submit" class="w-full" data-test="update-profile-button">
                        {{ __('Save') }}
                    </flux:button>
                </div>

            </div>
        </form>

        @if ($this->showDeleteUser)
            <livewire:pages::settings.delete-user-form />
        @endif
    </x-pages::settings.layout>
</section>
