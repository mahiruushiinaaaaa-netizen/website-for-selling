<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;

new class extends Component
{
    public string $name = '';
    public string $email = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
        ]);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function sendVerification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section class="card-premium p-8">
    <header class="mb-8">
        <h2 class="text-2xl font-black text-stone-800 dark:text-stone-100 italic tracking-tight">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-2 text-sm text-stone-500 font-medium">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form wire:submit="updateProfileInformation" class="space-y-6">
        <div>
            <x-input-label for="name" :value="__('Full Name')" class="text-stone-700 dark:text-stone-300 font-bold mb-1" />
            <x-text-input wire:model="name" id="name" name="name" type="text" class="mt-1 block w-full !rounded-2xl !border-stone-200 dark:!border-stone-800 focus:ring-bakery-500" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email Address')" class="text-stone-700 dark:text-stone-300 font-bold mb-1" />
            <x-text-input wire:model="email" id="email" name="email" type="email" class="mt-1 block w-full !rounded-2xl !border-stone-200 dark:!border-stone-800 focus:ring-bakery-500" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                <div class="mt-4 p-4 bg-bakery-50 dark:bg-bakery-900/10 rounded-2xl border border-bakery-100">
                    <p class="text-sm text-stone-800 dark:text-stone-200 font-medium">
                        {{ __('Your email address is unverified.') }}

                        <button wire:click.prevent="sendVerification" class="text-bakery-600 dark:text-bakery-400 font-black hover:underline focus:outline-none">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-black text-sm text-green-600 dark:text-green-400">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-4">
            <x-primary-button class="btn-premium">
                {{ __('Save Changes') }}
            </x-primary-button>

            <x-action-message class="me-3 font-black text-bakery-600 animate-pulse" on="profile-updated">
                {{ __('Information Saved.') }}
            </x-action-message>
        </div>
    </form>
</section>
