<?php

use App\Models\Order;
use Livewire\Volt\Component;

new class extends Component {
    public $previousOrderCount = 0;

    public function getOrdersProperty()
    {
        $orders = Order::with(['user', 'items.product', 'items.combo'])
            ->whereIn('status', ['pending', 'preparing', 'out_for_delivery'])
            ->latest()
            ->get();

        if ($orders->count() > $this->previousOrderCount) {
            $this->dispatch('play-ping');
            $this->dispatch('toast-show', 
                message: 'New order received from ' . $orders->first()->user->name . '!',
                type: 'info'
            );
        }

        $this->previousOrderCount = $orders->count();
        return $orders;
    }

    public function updateStatus($orderId, $status)
    {
        $order = Order::findOrFail($orderId);
        $order->update(['status' => $status]);
        
        $this->dispatch('toast-show', 
            message: 'Order status updated to ' . str_replace('_', ' ', $status),
            type: 'success'
        );
        $this->dispatch('order-status-updated', orderId: $orderId, status: $status);
    }

    public function markAsDelivered($orderId)
    {
        $this->updateStatus($orderId, 'delivered');
    }
}; ?>

<div wire:poll.15s>
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center space-x-3">
            <div class="w-3 h-3 bg-red-500 rounded-full animate-ping"></div>
            <h2 class="text-3xl font-black text-stone-800 dark:text-stone-100 italic tracking-tight">Live Orders</h2>
        </div>
        <div class="text-[10px] font-bold uppercase tracking-widest text-stone-400">
            Auto-refreshing every 15s
        </div>
    </div>

    @if($this->orders->isEmpty())
        <div class="py-24 text-center card-premium">
            <div class="mb-6 inline-flex p-6 bg-stone-50 dark:bg-zinc-900 rounded-full text-stone-200">
                <svg class="w-20 h-20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
            </div>
            <h4 class="text-2xl font-black text-stone-300 dark:text-zinc-700 italic">No Active Orders</h4>
            <p class="text-stone-400 mt-2 font-medium">When customers in Lower Bala order, they will appear here!</p>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            @foreach($this->orders as $order)
                <div class="card-premium p-8 relative overflow-hidden group {{ $order->status === 'pending' ? 'ring-2 ring-bakery-500 ring-offset-4 dark:ring-offset-stone-950' : '' }}">
                    @if($order->status === 'pending')
                        <div class="absolute top-0 right-0 px-4 py-1 bg-bakery-500 text-white text-[10px] font-black uppercase tracking-widest rounded-bl-xl">
                            New Order
                        </div>
                    @endif

                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <span class="text-[10px] font-black text-bakery-600 uppercase tracking-[0.2em] mb-1 block">Order #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="text-2xl font-black text-stone-800 dark:text-stone-100 italic tracking-tight">{{ $order->user->name }}</h3>
                            <p class="text-sm text-stone-500 font-bold mt-1">{{ $order->contact_number }}</p>
                        </div>
                        <div class="text-right">
                            <span class="text-2xl font-black text-stone-900 dark:text-stone-50 italic tracking-tighter shadow-bakery-500/10">₱{{ number_format($order->total_amount, 2) }}</span>
                            <div class="mt-2 text-[10px] font-black uppercase tracking-widest {{ $order->status === 'out_for_delivery' ? 'text-blue-500' : ($order->status === 'preparing' ? 'text-orange-500' : 'text-stone-400') }}">
                                {{ str_replace('_', ' ', $order->status) }}
                            </div>
                        </div>
                    </div>

                    <div class="bg-stone-50 dark:bg-stone-900/50 rounded-3xl p-6 mb-8 border border-stone-100 dark:border-stone-800">
                        <h4 class="text-[10px] font-black text-stone-400 uppercase tracking-widest mb-4">Items</h4>
                        <div class="space-y-3">
                            @foreach($order->items as $item)
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-bold text-stone-700 dark:text-stone-300">
                                        {{ $item->quantity }}x <span class="text-stone-900 dark:text-stone-100 font-black italic ml-1">{{ $item->product?->name ?? $item->combo?->name }}</span>
                                    </span>
                                    <span class="text-sm font-black text-bakery-600 italic">₱{{ number_format($item->price * $item->quantity, 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-8">
                        <h4 class="text-[10px] font-black text-stone-400 uppercase tracking-widest mb-2 flex items-center">
                            <svg class="w-3 h-3 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            Delivery Address
                        </h4>
                        <p class="text-sm text-stone-700 dark:text-stone-300 font-bold leading-relaxed">{{ $order->delivery_address }}</p>
                        @if($order->notes)
                            <div class="mt-4 p-4 bg-bakery-50 dark:bg-bakery-950/20 rounded-2xl border border-bakery-100 dark:border-bakery-900/20">
                                <p class="text-xs text-bakery-700 dark:text-bakery-400 italic leading-snug">
                                    <span class="font-black uppercase tracking-tighter text-[9px] block mb-1">Notes:</span>
                                    "{{ $order->notes }}"
                                </p>
                            </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        @if($order->status === 'pending')
                            <button wire:click="updateStatus({{ $order->id }}, 'preparing')" class="col-span-3 py-4 bg-bakery-600 hover:bg-bakery-700 text-white text-xs font-black uppercase tracking-widest rounded-2xl transition shadow-xl shadow-bakery-600/20 active:scale-95">
                                Accept & Start Preparing
                            </button>
                        @elseif($order->status === 'preparing')
                            <button wire:click="updateStatus({{ $order->id }}, 'out_for_delivery')" class="col-span-2 py-4 bg-orange-500 hover:bg-orange-600 text-white text-xs font-black uppercase tracking-widest rounded-2xl transition shadow-xl shadow-orange-600/20 active:scale-95">
                                Set to Out for Delivery
                            </button>
                            <button wire:click="updateStatus({{ $order->id }}, 'pending')" class="py-4 bg-stone-100 dark:bg-zinc-800 text-stone-400 text-[9px] font-black uppercase tracking-widest rounded-2xl transition hover:text-stone-600 active:scale-95">
                                Revert
                            </button>
                        @elseif($order->status === 'out_for_delivery')
                            <button wire:click="markAsDelivered({{ $order->id }})" class="col-span-2 py-4 bg-green-600 hover:bg-green-700 text-white text-xs font-black uppercase tracking-widest rounded-2xl transition shadow-xl shadow-green-600/20 active:scale-95">
                                Confirm Delivery
                            </button>
                            <button wire:click="updateStatus({{ $order->id }}, 'preparing')" class="py-4 bg-stone-100 dark:bg-zinc-800 text-stone-400 text-[9px] font-black uppercase tracking-widest rounded-2xl transition hover:text-stone-600 active:scale-95">
                                Revert
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
