<?php

use App\Models\Order;
use Livewire\Volt\Component;

new class extends Component {
    public $previousStatuses = [];

    public function getOrdersProperty()
    {
        $orders = Order::with(['items.product', 'items.combo'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        foreach ($orders as $order) {
            if (isset($this->previousStatuses[$order->id]) && $this->previousStatuses[$order->id] !== $order->status) {
                $statusLabel = str_replace('_', ' ', $order->status);
                $this->dispatch('play-ping');
                $this->dispatch('toast-show', 
                    message: "Order #{$order->id} is now {$statusLabel}!",
                    type: 'success'
                );
            }
            $this->previousStatuses[$order->id] = $order->status;
        }

        return $orders;
    }

    public function getProgress($status)
    {
        return match ($status) {
            'pending' => 25,
            'preparing' => 50,
            'out_for_delivery' => 75,
            'delivered' => 100,
            'rejected' => 0,
            default => 0,
        };
    }

    public function getStatusColor($status)
    {
        return match ($status) {
            'pending' => 'stone',
            'preparing' => 'orange',
            'out_for_delivery' => 'blue',
            'delivered' => 'green',
            'rejected' => 'red',
            default => 'stone',
        };
    }
}; ?>

<div wire:poll.15s class="space-y-10 pb-20">
    <header>
        <h2 class="text-4xl font-black text-stone-800 dark:text-stone-100 italic tracking-tight">My Orders</h2>
        <p class="text-stone-500 mt-2 font-medium">Tracking your delights in Lower Bala.</p>
    </header>

    @if($this->orders->isEmpty())
        <div class="py-20 text-center card-premium">
            <div class="mb-6 inline-flex p-6 bg-stone-50 dark:bg-zinc-900 rounded-full text-stone-200">
                <svg class="w-20 h-20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
            </div>
            <p class="text-stone-400 font-bold italic text-lg">No orders yet!</p>
            <a href="{{ route('dashboard') }}" class="mt-6 inline-block btn-premium italic tracking-wide" wire:navigate>Start Shopping</a>
        </div>
    @else
        <div class="space-y-8">
            @foreach($this->orders as $order)
                <div class="card-premium p-8 group transition-all hover:shadow-2xl">
                    <div class="flex justify-between items-start mb-8">
                        <div>
                            <span class="text-[10px] font-black text-bakery-600 uppercase tracking-[0.2em] mb-1 block">Order #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                            <span class="text-[10px] font-bold text-stone-400 uppercase tracking-widest">{{ $order->created_at->format('M d, Y • h:i A') }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-2xl font-black text-stone-900 dark:text-stone-50 italic tracking-tighter shadow-bakery-500/10">₱{{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>

                    @if($order->status !== 'rejected')
                        <div class="mb-10">
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-[10px] font-black uppercase tracking-widest {{ $order->status === 'delivered' ? 'text-green-600' : 'text-bakery-600 animate-pulse' }}">
                                    {{ str_replace('_', ' ', $order->status) }}
                                </span>
                                <span class="text-[10px] font-bold text-stone-400">{{ $this->getProgress($order->status) }}%</span>
                            </div>
                            <div class="h-3 bg-stone-100 dark:bg-zinc-900 rounded-full overflow-hidden p-0.5 border border-stone-200/50 dark:border-white/5">
                                <div class="h-full rounded-full bg-gradient-to-r from-bakery-500 to-bakery-600 transition-all duration-1000 ease-out shadow-sm" style="width: {{ $this->getProgress($order->status) }}%"></div>
                            </div>
                            <div class="mt-4 grid grid-cols-4 text-[8px] font-black uppercase tracking-tighter text-stone-400 px-1">
                                <div class="text-left {{ $this->getProgress($order->status) >= 25 ? 'text-bakery-600' : '' }}">Placed</div>
                                <div class="text-center {{ $this->getProgress($order->status) >= 50 ? 'text-bakery-600' : '' }}">Preparing</div>
                                <div class="text-center {{ $this->getProgress($order->status) >= 75 ? 'text-bakery-600' : '' }}">On Way</div>
                                <div class="text-right {{ $this->getProgress($order->status) >= 100 ? 'text-bakery-600' : '' }}">Arrived</div>
                            </div>
                        </div>
                    @else
                        <div class="mb-8 p-6 bg-red-50 dark:bg-red-950/20 rounded-3xl border border-red-100 dark:border-red-900/30 text-center">
                            <p class="text-sm font-black text-red-600 italic">This order was cancelled or rejected.</p>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <h4 class="text-[10px] font-black text-stone-400 uppercase tracking-widest mb-4">Your Treats</h4>
                            <div class="space-y-3">
                                @foreach($order->items as $item)
                                    <div class="flex flex-col flex-1 mx-4">
                                        <div class="flex justify-between items-center bg-stone-50/50 dark:bg-zinc-900/30 p-3 rounded-2xl border border-stone-100 dark:border-stone-800">
                                            <span class="text-sm font-bold text-stone-700 dark:text-stone-300">
                                                <span class="text-bakery-600">{{ $item->quantity }}x</span> {{ $item->product?->name ?? $item->combo?->name }}
                                            </span>
                                            <span class="text-sm font-black text-stone-900 dark:text-stone-100 italic">₱{{ number_format($item->price * $item->quantity, 2) }}</span>
                                        </div>
                                        @if($order->status === 'delivered' && $item->product_id)
                                            <livewire:shop.review-manager :product-id="$item->product_id" :key="'review-'.$item->id" />
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div>
                            <h4 class="text-[10px] font-black text-stone-400 uppercase tracking-widest mb-4">Delivery To</h4>
                            <div class="p-4 bg-stone-50/50 dark:bg-zinc-900/30 rounded-2xl border border-stone-100 dark:border-stone-800">
                                <p class="text-sm text-stone-700 dark:text-stone-300 font-bold leading-relaxed">{{ $order->delivery_address }}</p>
                                @if($order->notes)
                                    <div class="mt-4 pt-4 border-t border-stone-200/50 dark:border-stone-800">
                                        <p class="text-[10px] text-stone-400 italic font-medium leading-relaxed">
                                            <span class="font-black uppercase tracking-tighter text-[9px] block mb-1">Notes:</span>
                                            "{{ $order->notes }}"
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
