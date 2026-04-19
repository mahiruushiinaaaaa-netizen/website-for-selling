<?php

use App\Models\Order;
use App\Models\OrderItem;
use Livewire\Volt\Component;

new class extends Component {
    public $cart = [];
    public $total = 0;
    public $notes = '';
    public $orderPlaced = false;

    public $selectedZone = 'Lower Bala (Proper)';
    public $deliveryFee = 0;
    public $zones = [
        'Lower Bala (Proper)' => 0,
        'Upper Bala' => 15,
        'Magsaysay Proper' => 30,
        'Barangay Kasumi' => 40,
    ];

    public function mount()
    {
        $this->loadCart();
        $this->updatedSelectedZone($this->selectedZone);
    }

    public function updatedSelectedZone($value)
    {
        $this->deliveryFee = $this->zones[$value] ?? 0;
        $this->calculateTotal();
    }

    public function loadCart()
    {
        $this->cart = session()->get('cart', []);
        $this->calculateTotal();
    }

    public function calculateTotal()
    {
        $subtotal = array_reduce($this->cart, function($carry, $item) {
            return $carry + ($item['price'] * $item['quantity']);
        }, 0);

        $this->total = $subtotal + $this->deliveryFee;
    }

    public function updateQuantity($productId, $delta)
    {
        if (isset($this->cart[$productId])) {
            $this->cart[$productId]['quantity'] += $delta;
            if ($this->cart[$productId]['quantity'] <= 0) {
                unset($this->cart[$productId]);
                $this->dispatch('toast-show', message: 'Item removed from cart', type: 'info');
            } else {
                $this->dispatch('toast-show', message: 'Cart quantity updated', type: 'success');
            }
            session()->put('cart', $this->cart);
            $this->dispatch('cart-updated');
            $this->calculateTotal();
        }
    }

    public function placeOrder()
    {
        if (empty($this->cart)) return;

        $user = auth()->user();
        
        if ($user->verification_status !== 'verified') {
            $this->dispatch('error', 'Your account must be verified before ordering.');
            return;
        }

        $order = Order::create([
            'user_id' => $user->id,
            'total_amount' => $this->total,
            'status' => 'pending',
            'delivery_address' => $this->selectedZone . ': ' . $user->address,
            'contact_number' => $user->phone_number,
            'delivery_fee' => $this->deliveryFee,
            'notes' => $this->notes,
        ]);

        foreach ($this->cart as $id => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => is_numeric($id) ? $id : null,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);

            // Inventory Management
            if (is_numeric($id)) {
                $product = \App\Models\Product::find($id);
                if ($product && $product->track_stock) {
                    $product->decrement('stock', $item['quantity']);
                }
            } else {
                // Combo inventory: $id is likely string or null in OrderItem, but cart holds combo logic
                // we should check if it's a combo. In our shop-front addToCart, 
                // combos were added as individual products not a single combo object.
                // Wait, if combos were added as individual items, they are already numeric IDs!
            }
        }

        session()->forget('cart');
        $this->dispatch('cart-updated');
        $this->orderPlaced = true;
    }
}; ?>

<div class="px-6 py-10 pb-24">
    @if($orderPlaced)
        <div class="text-center py-20 animate-float">
            <div class="mb-6 inline-flex p-6 bg-bakery-100 dark:bg-bakery-900/40 rounded-full text-bakery-600 shadow-xl shadow-bakery-600/10">
                <svg class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
            </div>
            <h2 class="text-4xl font-black text-stone-800 dark:text-stone-100 italic tracking-tight">Success!</h2>
            <p class="text-stone-500 mt-4 max-w-xs mx-auto font-medium leading-relaxed">Your order has been placed. We'll be at your doorstep in Lower Bala soon!</p>
            <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('orders') }}" class="btn-premium italic tracking-wide !px-8" wire:navigate>Track My Order</a>
                <a href="{{ route('dashboard') }}" class="text-stone-400 font-black hover:text-bakery-600 transition tracking-tight py-4" wire:navigate>Back to Shop</a>
            </div>
        </div>
    @elseif(empty($cart))
        <div class="text-center py-20">
            <div class="mb-6 inline-flex p-6 bg-stone-100 dark:bg-zinc-900 rounded-full text-stone-300">
                <svg class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
            </div>
            <p class="text-stone-400 font-bold italic text-lg">Your cart is feeling light...</p>
            <a href="{{ route('dashboard') }}" class="mt-6 inline-block text-bakery-600 font-black italic hover:underline" wire:navigate>Browse our menu</a>
        </div>
    @else
        <h2 class="text-3xl font-black text-stone-800 dark:text-stone-100 mb-8 italic tracking-tight">Order Review</h2>

        <div class="space-y-6">
            @foreach($cart as $id => $item)
                <div class="card-premium p-6 flex justify-between items-center group">
                    <div class="flex items-center space-x-5">
                        <div class="h-20 w-20 bg-stone-100 dark:bg-zinc-950 rounded-2xl flex-shrink-0 overflow-hidden shadow-inner">
                            @if(isset($item['image']))
                                <img src="{{ Storage::url($item['image']) }}" class="h-full w-full object-cover transition-transform group-hover:scale-110">
                            @endif
                        </div>
                        <div>
                            <h4 class="font-black text-stone-800 dark:text-stone-100 text-base leading-tight">{{ $item['name'] }}</h4>
                            <p class="text-bakery-600 font-black text-sm mt-1">₱{{ number_format($item['price'], 2) }}</p>
                        </div>
                    </div>
                    <div class="flex flex-col items-center space-y-2 bg-stone-50 dark:bg-zinc-950 rounded-2xl p-2 border border-stone-100 dark:border-stone-800 shadow-inner">
                        <button wire:click="updateQuantity('{{ $id }}', 1)" class="text-stone-400 hover:text-bakery-600 transition p-1">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                        </button>
                        <span class="text-stone-800 dark:text-stone-100 font-extrabold w-6 text-center text-sm">{{ $item['quantity'] }}</span>
                        <button wire:click="updateQuantity('{{ $id }}', -1)" class="text-stone-400 hover:text-bakery-600 transition p-1">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M20 12H4" /></svg>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-12 space-y-6">
            <div class="bg-bakery-50 dark:bg-bakery-950/20 p-8 rounded-[2rem] border border-bakery-100 dark:border-bakery-900/30">
                <div class="flex justify-between items-center mb-6 border-b border-bakery-200/50 dark:border-bakery-800/50 pb-4">
                    <span class="text-stone-500 font-bold uppercase text-[10px] tracking-widest">Subtotal</span>
                    <span class="text-lg font-black text-stone-800 dark:text-stone-100 italic">₱{{ number_format($total, 2) }}</span>
                </div>
                <div class="flex justify-between items-center mb-6">
                    <span class="text-stone-500 font-bold uppercase text-[10px] tracking-widest">Delivery Fee</span>
                    <span class="text-lg font-black text-bakery-600 italic">
                        @if($deliveryFee > 0)
                            ₱{{ number_format($deliveryFee, 2) }}
                        @else
                            FREE
                        @endif
                    </span>
                </div>
                <div class="flex justify-between items-center pt-2">
                    <span class="text-stone-800 dark:text-stone-100 font-black text-lg italic uppercase tracking-tighter">Total</span>
                    <span class="text-3xl font-black text-stone-900 dark:text-stone-50 italic tracking-tighter shadow-bakery-500/20">₱{{ number_format($total, 2) }}</span>
                </div>
            </div>

            <div class="space-y-2">
                <x-input-label for="zone" :value="__('Delivery Area')" class="text-stone-500 font-bold uppercase text-[10px] tracking-widest px-1" />
                <select wire:model.live="selectedZone" id="zone" class="block w-full border-stone-200 dark:border-stone-800 dark:bg-zinc-900 dark:text-stone-300 focus:ring-2 focus:ring-bakery-500 rounded-3xl p-5 text-sm font-black shadow-inner">
                    @foreach($zones as $name => $fee)
                        <option value="{{ $name }}">{{ $name }} (₱{{ $fee }})</option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-2">
                <x-input-label for="notes" :value="__('Special Instructions')" class="text-stone-500 font-bold uppercase text-[10px] tracking-widest px-1" />
                <textarea wire:model="notes" id="notes" class="block w-full border-stone-200 dark:border-stone-800 dark:bg-zinc-900 dark:text-stone-300 focus:ring-2 focus:ring-bakery-500 rounded-3xl p-5 text-sm font-medium shadow-inner" placeholder="Purok center, house with blue gate..."></textarea>
            </div>

            <button wire:click="placeOrder" class="w-full !rounded-[2rem] !py-6 btn-premium text-xl italic tracking-wider shadow-2xl">
                Confirm Order
            </button>
            <p class="text-center text-[10px] text-stone-400 font-bold uppercase tracking-widest">Payment collect on delivery in Lower Bala</p>
        </div>
    @endif
</div>

