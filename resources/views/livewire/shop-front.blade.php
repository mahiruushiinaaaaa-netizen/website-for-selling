<?php

use App\Models\Product;
use App\Models\Category;
use App\Models\Combo;
use Livewire\Volt\Component;

new class extends Component {
    public $selectedCategory = null;
    public $search = '';

    public function selectCategory($id)
    {
        $this->selectedCategory = $id;
    }

    public function addToCart($id, $isCombo = false)
    {
        $cart = session()->get('cart', []);

        if ($isCombo) {
            $combo = Combo::with('products')->findOrFail($id);
            foreach ($combo->products as $product) {
                $qty = $product->pivot->quantity;
                if (isset($cart[$product->id])) {
                    $cart[$product->id]['quantity'] += $qty;
                } else {
                    $cart[$product->id] = [
                        "name" => $product->name,
                        "quantity" => $qty,
                        "price" => $product->price,
                        "image" => $product->image
                    ];
                }
            }
            $message = $combo->name . ' bundle added!';
        } else {
            $product = Product::findOrFail($id);
            if(isset($cart[$id])) {
                $cart[$id]['quantity']++;
            } else {
                $cart[$id] = [
                    "name" => $product->name,
                    "quantity" => 1,
                    "price" => $product->price,
                    "image" => $product->image
                ];
            }
            $message = $product->name . ' added to cart!';
        }
        
        session()->put('cart', $cart);
        $this->dispatch('cart-updated');
        $this->dispatch('toast-show', message: $message, type: 'success');
    }

    public function getProductsProperty()
    {
        $query = Product::where('is_active', true)
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        if ($this->selectedCategory) {
            $query->where('category_id', $this->selectedCategory);
        }

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        return $query->get();
    }

    public function getCategoriesProperty()
    {
        return Category::all();
    }

    public function getActiveAnnouncementProperty()
    {
        return \App\Models\Announcement::where('is_active', true)->latest()->first();
    }

    public function getCombosProperty()
    {
        return Combo::with(['products' => function($q) {
            $q->withAvg('reviews', 'rating')->withCount('reviews');
        }])->where('is_active', true)->get();
    }
}; ?>

<div class="space-y-8 pb-24">
    <!-- Announcement Bar -->
    @if($this->activeAnnouncement)
        <div class="mx-4 mt-4 overflow-hidden relative group">
            <div class="absolute inset-0 bg-amber-500/10 dark:bg-amber-500/5 blur-xl rounded-full translate-y-8"></div>
            <div class="relative glass !rounded-2xl border-amber-500/20 dark:border-amber-500/10 py-3 px-6 flex items-center space-x-4 animate-pulse-slow">
                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-amber-500 text-white flex items-center justify-center shadow-lg shadow-amber-500/20">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" /></svg>
                </div>
                <div class="flex-1 overflow-hidden">
                    <p class="text-amber-800 dark:text-amber-300 text-sm font-black italic tracking-wide truncate">
                        {{ $this->activeAnnouncement->content }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    <!-- Hero / Featured Section -->
    <div class="relative h-64 rounded-[2.5rem] overflow-hidden shadow-2xl mx-4 group">
        <img src="https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&q=80&w=1200" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Bakery Hero">
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex flex-col justify-end p-8">
            <span class="inline-block px-3 py-1 bg-bakery-500 text-white text-[10px] font-black uppercase tracking-widest rounded-full mb-3 w-fit">Freshly Baked</span>
            <h1 class="text-white text-3xl font-extrabold tracking-tight italic">Today's Specials</h1>
            <p class="text-stone-300 text-sm mt-1 max-w-xs font-medium">Handcrafted with love in the heart of Lower Bala.</p>
        </div>
    </div>

    <!-- Loyalty / Personal Greeting -->
    @auth
        <div class="px-6">
            <div class="card-premium p-6 relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-32 h-32 bg-stone-100 dark:bg-stone-800/30 rounded-full blur-2xl -mr-16 -mt-16"></div>
                <div class="flex items-center justify-between relative z-10">
                    <div class="flex items-center space-x-4">
                        <div class="w-14 h-14 rounded-2xl bg-stone-100 dark:bg-zinc-800 flex items-center justify-center border border-stone-100 dark:border-stone-700 shadow-inner overflow-hidden">
                             @php $rank = auth()->user()->loyalty_rank; @endphp
                             @if($rank->level == 4)
                                <svg class="w-8 h-8 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd" /></svg>
                             @else
                                <svg class="w-8 h-8 text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                             @endif
                        </div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-stone-400">Welcome Back,</p>
                            <h4 class="text-lg font-black text-stone-800 dark:text-stone-100 italic tracking-tight leading-none">{{ auth()->user()->name }}</h4>
                        </div>
                    </div>
                    <div class="text-right">
                        @php $rank = auth()->user()->loyalty_rank; @endphp
                        <span class="inline-block px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest bg-{{ $rank->color }}-50 dark:bg-{{ $rank->color }}-900/20 text-{{ $rank->color }}-600 border border-{{ $rank->color }}-100 dark:border-{{ $rank->color }}-800">
                            {{ $rank->name }}
                        </span>
                    </div>
                </div>

                <div class="mt-6">
                    <div class="flex justify-between items-center mb-2">
                         <span class="text-[8px] font-black uppercase tracking-widest text-stone-400">Shop Loyalty Rank</span>
                         <span class="text-[8px] font-black text-bakery-600">{{ round(auth()->user()->loyalty_progress) }}% to next rank</span>
                    </div>
                    <div class="h-1.5 w-full bg-stone-100 dark:bg-zinc-800 rounded-full overflow-hidden">
                        <div class="h-full bg-bakery-600 rounded-full transition-all duration-1000" style="width: {{ auth()->user()->loyalty_progress }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    @endauth

    <!-- Search & Filter Area -->
    <div class="px-6 space-y-6">
        <div class="relative group">
            <span class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none transition-colors group-focus-within:text-bakery-500">
                <svg class="h-5 w-5 text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input wire:model.live="search" type="text" class="block w-full pl-12 pr-4 py-4 rounded-3xl border-none ring-1 ring-stone-200 dark:ring-stone-800 dark:bg-zinc-900 dark:text-stone-200 focus:ring-2 focus:ring-bakery-500 transition shadow-inner" placeholder="Search our bakery delights...">
        </div>

        <!-- Horizontal Categories -->
        <div class="flex space-x-3 overflow-x-auto pb-4 no-scrollbar">
            <button wire:click="selectCategory(null)" class="flex-shrink-0 px-6 py-2.5 rounded-2xl text-sm font-bold transition-all shadow-sm {{ is_null($selectedCategory) ? 'bg-bakery-600 text-white shadow-bakery-600/30 -translate-y-0.5' : 'bg-white dark:bg-zinc-900 text-stone-600 dark:text-stone-400 hover:bg-stone-50' }}">
                All Items
            </button>
            @foreach($this->categories as $category)
                <button wire:click="selectCategory({{ $category->id }})" class="flex-shrink-0 px-6 py-2.5 rounded-2xl text-sm font-bold transition-all shadow-sm {{ $selectedCategory == $category->id ? 'bg-bakery-600 text-white shadow-bakery-600/30 -translate-y-0.5' : 'bg-white dark:bg-zinc-900 text-stone-600 dark:text-stone-400 hover:bg-stone-50' }}">
                    {{ $category->name }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- Bundles Section -->
    @if($this->combos->isNotEmpty())
    <div class="px-6">
        <div class="flex items-center justify-between mb-6 px-2">
            <div>
                <h2 class="text-2xl font-black text-stone-800 dark:text-stone-100 italic tracking-tight leading-tight">Bundles & Save</h2>
                <p class="text-[10px] font-bold text-stone-400 uppercase tracking-[0.2em] mt-1">Best value for Lower Bala</p>
            </div>
            <div class="w-10 h-10 rounded-full bg-bakery-50 dark:bg-bakery-900/30 flex items-center justify-center text-bakery-600">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
        </div>
        
        <div class="flex space-x-6 overflow-x-auto pb-8 no-scrollbar -mx-2 px-2">
            @foreach($this->combos as $combo)
                <div class="flex-shrink-0 w-[280px] card-premium group overflow-hidden flex flex-col hover:shadow-2xl hover:shadow-bakery-600/10 transition-all duration-500">
                    <div class="relative h-40">
                        @if($combo->image)
                            <img src="{{ Storage::url($combo->image) }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="{{ $combo->name }}">
                        @endif
                        @if($combo->savings > 0)
                            <div class="absolute top-3 left-3 bg-bakery-600 text-white text-[9px] font-black uppercase tracking-widest px-3 py-1 rounded-full shadow-lg">
                                Save ₱{{ round($combo->savings) }}
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-4">
                            <h4 class="text-white font-black italic tracking-tight">{{ $combo->name }}</h4>
                        </div>
                    </div>
                    
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div class="space-y-3">
                            <div class="flex flex-wrap gap-1.5 mt-1">
                                @foreach($combo->products as $p)
                                    <span class="text-[8px] font-black uppercase tracking-tighter bg-stone-50 dark:bg-zinc-900 text-stone-500 px-2 py-1 rounded-lg border border-stone-100 dark:border-stone-800">
                                        {{ $p->pivot->quantity }}x {{ $p->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex items-center justify-between mt-6 pt-4 border-t border-stone-100 dark:border-stone-800">
                            <div>
                                <span class="text-lg font-black text-stone-900 dark:text-stone-50 italic">₱{{ number_format($combo->price, 2) }}</span>
                                <span class="block text-[9px] font-bold text-stone-400 line-through">₱{{ number_format($combo->regular_price, 2) }}</span>
                            </div>
                            <button wire:click="addToCart({{ $combo->id }}, true)" class="w-10 h-10 bg-bakery-600 hover:bg-bakery-700 text-white rounded-xl flex items-center justify-center transition shadow-lg shadow-bakery-600/20 active:scale-90">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Products Grid -->
    <div class="px-6">
        <div class="flex items-center justify-between mb-8 px-2">
            <div>
                <h2 class="text-2xl font-black text-stone-800 dark:text-stone-100 italic tracking-tight">Daily Menu</h2>
                <p class="text-[10px] font-bold text-stone-400 uppercase tracking-[0.2em] mt-1">Baked for you today</p>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-6 md:grid-cols-3 lg:grid-cols-4">
            @forelse($this->products as $product)
                <div class="card-premium overflow-hidden flex flex-col group transition-all hover:shadow-2xl hover:shadow-bakery-600/10 hover:-translate-y-1">
                    <div class="relative h-40">
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" class="w-full h-full object-cover" alt="{{ $product->name }}">
                        @else
                            <div class="w-full h-full bg-bakery-50 dark:bg-bakery-900/10 flex items-center justify-center text-bakery-300">
                                <svg class="w-16 h-16 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            </div>
                        @endif
                        <div class="absolute top-3 right-3">
                            <span class="px-2 py-1 bg-white/90 dark:bg-black/50 backdrop-blur-md rounded-lg text-[10px] font-black text-bakery-600 uppercase tracking-tighter shadow-sm">
                                Verified Local
                            </span>
                        </div>
                    </div>
                    <div class="p-4 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-[10px] font-bold text-stone-400 uppercase tracking-widest">{{ $product->category->name }}</span>
                                @if($product->track_stock && $product->stock <= 5 && $product->stock > 0)
                                    <span class="text-[8px] font-black text-red-500 uppercase flex items-center">
                                        <span class="w-1 h-1 bg-red-500 rounded-full mr-1 animate-pulse"></span>
                                        Only {{ $product->stock }} left
                                    </span>
                                @endif
                            </div>
                            <h3 class="text-stone-800 dark:text-stone-100 font-extrabold text-sm leading-tight mt-1 line-clamp-2">{{ $product->name }}</h3>
                            
                            <div class="flex items-center space-x-1 mt-1 mb-1">
                                <div class="flex items-center">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-2.5 h-2.5 {{ $product->average_rating >= $i ? 'text-bakery-500' : 'text-stone-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                    @endfor
                                </div>
                                <span class="text-[8px] font-bold text-stone-400">
                                    @if($product->review_count > 0)
                                        ({{ $product->review_count }})
                                    @else
                                        New!
                                    @endif
                                </span>
                            </div>

                            <p class="text-bakery-600 font-black text-lg mt-1 italic tracking-tight">₱{{ number_format($product->price, 2) }}</p>
                        </div>

                        @if($product->track_stock && $product->stock <= 0)
                            <div class="mt-4 w-full py-3 bg-stone-100 dark:bg-stone-800/50 text-stone-400 text-xs font-black rounded-2xl border border-stone-100 dark:border-stone-800 flex items-center justify-center space-x-2 cursor-not-allowed">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <span>Sold Out Today</span>
                            </div>
                        @else
                            <button wire:click="addToCart({{ $product->id }})" class="mt-4 w-full py-3 bg-bakery-600 hover:bg-bakery-700 text-white text-xs font-black rounded-2xl transition shadow-lg shadow-bakery-600/20 active:scale-95 flex items-center justify-center space-x-2">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                                <span>Add to Cart</span>
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full py-24 text-center">
                    <div class="mb-6 inline-flex p-6 bg-bakery-50 dark:bg-bakery-900/10 rounded-full text-bakery-200 dark:text-bakery-800">
                        <svg class="w-20 h-20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                    </div>
                    <h4 class="text-2xl font-black text-stone-800 dark:text-stone-100 italic">No Delights Found</h4>
                    <p class="text-stone-500 mt-2 font-medium">We couldn't find any items matching your search. Try another category!</p>
                    <button wire:click="$set('search', '')" class="mt-8 text-bakery-600 font-black hover:underline">Clear search filters</button>
                </div>
            @endforelse
        </div>
    </div>
</div>
