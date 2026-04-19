<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Volt\Component;

new class extends Component
{
    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Update the password for the currently authenticated user.
     */
    public function updatePassword(): void
    {
        try {
            $validated = $this->validate([
                'current_password' => ['required', 'string', 'current_password'],
                'password' => ['required', 'string', Password::defaults(), 'confirmed'],
            ]);
        } catch (ValidationException $e) {
            $this->reset('current_password', 'password', 'password_confirmation');

            throw $e;
        }

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset('current_password', 'password', 'password_confirmation');

        $this->dispatch('password-updated');
    }
}; ?>

<section class="card-premium p-8">
    <header class="mb-8">
        <h2 class="text-2xl font-black text-stone-800 dark:text-stone-100 italic tracking-tight">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-2 text-sm text-stone-500 font-medium">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form wire:submit="updatePassword" class="space-y-6">
        <div>
            <x-input-label for="update_password_current_password" :value="__('Current Password')" class="text-stone-700 dark:text-stone-300 font-bold mb-1" />
            <x-text-input wire:model="current_password" id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full !rounded-2xl !border-stone-200 dark:!border-stone-800 focus:ring-bakery-500" autocomplete="current-password" />
            <x-input-error :messages="$errors->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" :value="__('New Password')" class="text-stone-700 dark:text-stone-300 font-bold mb-1" />
            <x-text-input wire:model="password" id="update_password_password" name="password" type="password" class="mt-1 block w-full !rounded-2xl !border-stone-200 dark:!border-stone-800 focus:ring-bakery-500" autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" class="text-stone-700 dark:text-stone-300 font-bold mb-1" />
            <x-text-input wire:model="password_confirmation" id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full !rounded-2xl !border-stone-200 dark:!border-stone-800 focus:ring-bakery-500" autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4 pt-4">
            <x-primary-button class="btn-premium">
                {{ __('Update Password') }}
            </x-primary-button>

            <x-action-message class="me-3 font-black text-bakery-600 animate-pulse" on="password-updated">
                {{ __('Password Updated.') }}
            </x-action-message>
        </div>
    </form>
</section>
