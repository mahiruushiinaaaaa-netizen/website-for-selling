<?php
use Livewire\Volt\Component;
new class extends Component {}; ?>

<div class="fixed bottom-6 left-1/2 -translate-x-1/2 w-[90%] max-w-md z-50">
    <div class="glass !rounded-[2.5rem] p-2 shadow-2xl shadow-bakery-600/20 flex items-center justify-around border border-white/40 dark:border-white/5">
        <a href="{{ route('dashboard') }}" wire:navigate class="flex flex-col items-center px-4 py-2 rounded-2xl transition hover:bg-stone-100 dark:hover:bg-zinc-800 {{ request()->routeIs('dashboard') ? 'text-bakery-600 bg-bakery-50 dark:bg-bakery-900/20 shadow-inner' : 'text-stone-400' }}">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="{{ request()->routeIs('dashboard') ? '2.5' : '2' }}"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
            <span class="text-[9px] font-black uppercase tracking-tighter mt-1">Shop</span>
        </a>

        <a href="{{ route('orders') }}" wire:navigate class="flex flex-col items-center px-4 py-2 rounded-2xl transition hover:bg-stone-100 dark:hover:bg-zinc-800 {{ request()->routeIs('orders') ? 'text-bakery-600 bg-bakery-50 dark:bg-bakery-900/20 shadow-inner' : 'text-stone-400' }}">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="{{ request()->routeIs('orders') ? '2.5' : '2' }}"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
            <span class="text-[9px] font-black uppercase tracking-tighter mt-1">Orders</span>
        </a>
        
        <a href="{{ url('/cart') }}" wire:navigate class="flex flex-col items-center px-4 py-2 rounded-2xl transition hover:bg-stone-100 dark:hover:bg-zinc-800 relative {{ request()->is('cart') ? 'text-bakery-600 bg-bakery-50 dark:bg-bakery-900/20 shadow-inner' : 'text-stone-400' }}">
            <div class="relative">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="{{ request()->is('cart') ? '2.5' : '2' }}"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                <livewire:shop.cart-summary />
            </div>
            <span class="text-[9px] font-black uppercase tracking-tighter mt-1">Cart</span>
        </a>

        <a href="{{ route('profile') }}" wire:navigate class="flex flex-col items-center px-4 py-2 rounded-2xl transition hover:bg-stone-100 dark:hover:bg-zinc-800 {{ request()->routeIs('profile') ? 'text-bakery-600 bg-bakery-50 dark:bg-bakery-900/20 shadow-inner' : 'text-stone-400' }}">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="{{ request()->routeIs('profile') ? '2.5' : '2' }}"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
            <span class="text-[9px] font-black uppercase tracking-tighter mt-1">Me</span>
        </a>
    </div>
</div>
