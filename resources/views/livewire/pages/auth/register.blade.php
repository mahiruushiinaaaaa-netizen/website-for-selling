<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;

new #[Layout('layouts.guest')] class extends Component
{
    use WithFileUploads;

    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $phone_number = '';
    public string $address = '';
    public $identity_proof;

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
            'phone_number' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
            'identity_proof' => ['required', 'image', 'max:2048'], // 2MB Max
        ]);

        $validated['password'] = Hash::make($validated['password']);
        
        if ($this->identity_proof) {
            $validated['identity_proof'] = $this->identity_proof->store('identities', 'public');
        }

        $validated['verification_status'] = 'pending';

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="space-y-6">
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-stone-900 dark:text-stone-100 italic">Create Account</h2>
        <p class="text-sm text-stone-500 mt-2">Join our community in Lower Bala</p>
    </div>

    <form wire:submit="register" class="space-y-5">
        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Full Name')" class="text-stone-700 dark:text-stone-300 font-semibold" />
            <x-text-input wire:model="name" id="name" class="block mt-1 w-full !rounded-xl !border-stone-200 dark:!border-stone-800" type="text" name="name" required autofocus autocomplete="name" placeholder="Juan Dela Cruz" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" class="text-stone-700 dark:text-stone-300 font-semibold" />
            <x-text-input wire:model="email" id="email" class="block mt-1 w-full !rounded-xl !border-stone-200 dark:!border-stone-800" type="email" name="email" required autocomplete="username" placeholder="juan@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Phone Number -->
            <div>
                <x-input-label for="phone_number" :value="__('Phone Number')" class="text-stone-700 dark:text-stone-300 font-semibold" />
                <x-text-input wire:model="phone_number" id="phone_number" class="block mt-1 w-full !rounded-xl !border-stone-200 dark:!border-stone-800" type="text" name="phone_number" required placeholder="09123456789" />
                <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
            </div>

            <!-- Address -->
            <div>
                <x-input-label for="address" :value="__('Delivery Address')" class="text-stone-700 dark:text-stone-300 font-semibold" />
                <x-text-input wire:model="address" id="address" class="block mt-1 w-full !rounded-xl !border-stone-200 dark:!border-stone-800" type="text" name="address" required placeholder="Purok 1, Lower Bala" />
                <x-input-error :messages="$errors->get('address')" class="mt-2" />
            </div>
        </div>

        <!-- Identity Proof -->
        <div class="p-4 bg-bakery-50 dark:bg-bakery-900/10 rounded-2xl border border-bakery-200 dark:border-bakery-800/50">
            <x-input-label for="identity_proof" :value="__('Identity Verification')" class="text-bakery-800 dark:text-bakery-400 font-bold" />
            <p class="text-[10px] text-bakery-600 dark:text-bakery-500 mb-2 font-medium">Please upload a photo of your ID or a selfie for verification.</p>
            <input wire:model="identity_proof" id="identity_proof" class="block mt-1 w-full text-xs text-stone-900 border border-stone-200 rounded-xl cursor-pointer bg-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-bakery-100 file:text-bakery-700 hover:file:bg-bakery-200 transition dark:bg-zinc-900 dark:text-stone-400 dark:border-stone-800 dark:file:bg-bakery-900/30 dark:file:text-bakery-400" type="file" name="identity_proof" required />
            <div wire:loading wire:target="identity_proof" class="text-xs text-bakery-600 mt-2 font-bold animate-pulse italic">Uploading proof...</div>
            <x-input-error :messages="$errors->get('identity_proof')" class="mt-2" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password')" class="text-stone-700 dark:text-stone-300 font-semibold" />
                <x-text-input wire:model="password" id="password" class="block mt-1 w-full !rounded-xl !border-stone-200 dark:!border-stone-800" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-stone-700 dark:text-stone-300 font-semibold" />
                <x-text-input wire:model="password_confirmation" id="password_confirmation" class="block mt-1 w-full !rounded-xl !border-stone-200 dark:!border-stone-800" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>

        <div class="pt-4 space-y-4">
            <x-primary-button class="w-full !rounded-2xl !py-4 btn-premium flex justify-center text-lg italic tracking-wider">
                {{ __('Register Now') }}
            </x-primary-button>

            <div class="text-center">
                <a class="text-sm text-stone-500 hover:text-bakery-600 transition font-medium" href="{{ route('login') }}" wire:navigate>
                    {{ __('Already have an account? Log in') }}
                </a>
            </div>
        </div>
    </form>
</div>
