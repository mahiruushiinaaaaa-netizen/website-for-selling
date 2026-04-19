<?php

use App\Models\User;
use Livewire\Volt\Component;
use Illuminate\Support\Facades\Storage;

new class extends Component {
    public function getPendingUsersProperty()
    {
        return User::where('verification_status', 'pending')->where('is_admin', false)->get();
    }

    public function verifyUser($userId)
    {
        $user = User::findOrFail($userId);
        $user->update(['verification_status' => 'verified']);
        $this->dispatch('user-verified');
    }

    public function rejectUser($userId)
    {
        $user = User::findOrFail($userId);
        // Optionally delete the image or mark as rejected
        $user->update(['verification_status' => 'rejected']);
        $this->dispatch('user-rejected');
    }
}; ?>

<div class="space-y-6">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-3xl font-black text-stone-800 dark:text-stone-100 italic tracking-tight">Pending Approvals</h2>
            <p class="text-sm text-stone-500 font-medium">Review new community members in Lower Bala.</p>
        </div>
        <div class="px-4 py-2 bg-bakery-100 dark:bg-bakery-900/30 rounded-2xl text-bakery-600 font-black text-xs uppercase tracking-widest animate-pulse">
            {{ count($this->pendingUsers) }} Waiting
        </div>
    </div>
    
    @if($this->pendingUsers->isEmpty())
        <div class="py-20 text-center card-premium">
            <p class="text-stone-400 font-bold italic">All clear! No pending verifications.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($this->pendingUsers as $user)
                <div class="card-premium p-6 flex flex-col justify-between group">
                    <div class="flex items-start space-x-6">
                        <div class="flex-shrink-0">
                            @if($user->identity_proof)
                                <a href="{{ Storage::url($user->identity_proof) }}" target="_blank" class="block relative overflow-hidden rounded-[1.5rem] shadow-lg">
                                    <img src="{{ Storage::url($user->identity_proof) }}" class="h-32 w-32 object-cover transition-transform duration-500 group-hover:scale-110" alt="Identity Proof">
                                    <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                    </div>
                                </a>
                            @else
                                <div class="h-32 w-32 bg-stone-100 dark:bg-zinc-900 rounded-[1.5rem] flex items-center justify-center text-red-300">
                                    <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h4 class="text-xl font-black text-stone-800 dark:text-stone-100 tracking-tight leading-tight">{{ $user->name }}</h4>
                            <div class="mt-2 space-y-1">
                                <p class="text-xs text-stone-500 font-medium flex items-center">
                                    <svg class="w-3 h-3 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                    {{ $user->email }}
                                </p>
                                <p class="text-xs text-stone-500 font-medium flex items-center">
                                    <svg class="w-3 h-3 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                                    {{ $user->phone_number }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-8 grid grid-cols-2 gap-3">
                        <button wire:click="verifyUser({{ $user->id }})" class="py-3 bg-green-600 hover:bg-green-700 text-white text-xs font-black uppercase tracking-widest rounded-2xl transition shadow-lg shadow-green-600/20 active:scale-95">
                            Verify
                        </button>
                        <button wire:click="rejectUser({{ $user->id }})" class="py-3 bg-red-600 hover:bg-red-700 text-white text-xs font-black uppercase tracking-widest rounded-2xl transition shadow-lg shadow-red-600/20 active:scale-95">
                            Reject
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
