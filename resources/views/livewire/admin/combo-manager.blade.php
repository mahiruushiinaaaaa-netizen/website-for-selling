<?php

use App\Models\Combo;
use App\Models\Product;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;

new class extends Component {
    use WithFileUploads;

    public $combos;
    public $allProducts;
    
    // Form fields
    public $comboId;
    public $name = '';
    public $description = '';
    public $price = 0;
    public $image;
    public $productQuantities = []; // [productId => quantity]
    public $is_active = true;

    public $isEditing = false;

    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $this->combos = Combo::with('products')->get();
        $this->allProducts = Product::where('is_active', true)->get();
        
        // Initialize quantities with 0 for all products
        if (!$this->isEditing) {
            foreach ($this->allProducts as $product) {
                $this->productQuantities[$product->id] = 0;
            }
        }
    }

    public function editCombo($id)
    {
        $this->resetForm();
        $combo = Combo::with('products')->findOrFail($id);
        $this->comboId = $combo->id;
        $this->name = $combo->name;
        $this->description = $combo->description;
        $this->price = $combo->price;
        $this->is_active = $combo->is_active;
        
        foreach ($combo->products as $product) {
            $this->productQuantities[$product->id] = $product->pivot->quantity;
        }
        $this->isEditing = true;
    }

    public function updateQuantity($productId, $delta)
    {
        $current = $this->productQuantities[$productId] ?? 0;
        $this->productQuantities[$productId] = max(0, $current + $delta);
    }

    public function getRegularTotalProperty()
    {
        $total = 0;
        foreach ($this->allProducts as $product) {
            $qty = $this->productQuantities[$product->id] ?? 0;
            $total += $product->price * $qty;
        }
        return $total;
    }

    public function saveCombo()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => $this->isEditing ? 'nullable|image|max:2048' : 'required|image|max:2048',
        ]);

        $selectedProducts = array_filter($this->productQuantities, fn($q) => $q > 0);
        if (empty($selectedProducts)) {
            $this->addError('selectedProducts', 'Please select at least one product.');
            return;
        }

        $data = [
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'price' => $this->price,
            'description' => $this->description,
            'is_active' => $this->is_active,
        ];

        if ($this->image) {
            $data['image'] = $this->image->store('combos', 'public');
        }

        if ($this->isEditing) {
            $combo = Combo::find($this->comboId);
            $combo->update($data);
        } else {
            $combo = Combo::create($data);
        }

        // Sync products with quantities
        $syncData = [];
        foreach ($selectedProducts as $productId => $qty) {
            $syncData[$productId] = ['quantity' => $qty];
        }
        $combo->products()->sync($syncData);

        $this->resetForm();
        $this->loadData();
        $this->dispatch('toast-show', message: 'Combo successfully saved!', type: 'success');
    }

    public function resetForm()
    {
        $this->reset(['comboId', 'name', 'description', 'price', 'image', 'productQuantities', 'isEditing']);
        $this->is_active = true;
        foreach ($this->allProducts as $product) {
            $this->productQuantities[$product->id] = 0;
        }
    }

    public function deleteCombo($id)
    {
        Combo::find($id)->delete();
        $this->loadData();
        $this->dispatch('toast-show', message: 'Combo deleted', type: 'info');
    }
}; ?>

<div class="space-y-10">
    <!-- Form Section -->
    <div class="card-premium p-8 lg:p-12 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-bakery-100/20 dark:bg-bakery-900/10 rounded-full blur-3xl -mr-32 -mt-32"></div>
        
        <div class="relative z-10">
            <h2 class="text-3xl font-black text-stone-800 dark:text-stone-100 italic tracking-tight mb-2">{{ $isEditing ? 'Edit Bundle' : 'Create New Bundle' }}</h2>
            <p class="text-stone-500 font-medium text-sm mb-10">Select products and set quantities to build a value combo.</p>

            <form wire:submit.prevent="saveCombo" class="space-y-10">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-6">
                        <div>
                            <x-input-label for="c_name" :value="__('Combo Name')" class="text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2" />
                            <input wire:model="name" id="c_name" type="text" class="block w-full border-stone-100 dark:border-stone-800 dark:bg-zinc-950 focus:ring-2 focus:ring-bakery-500 rounded-2xl p-4 text-sm font-bold shadow-inner" placeholder="e.g. Breakfast Family Pack" required />
                        </div>
                        
                        <div>
                            <x-input-label for="c_price" :value="__('Special Combo Price')" class="text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2" />
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-stone-400 font-black">₱</span>
                                <input wire:model="price" id="c_price" type="number" step="0.01" class="block w-full border-stone-100 dark:border-stone-800 dark:bg-zinc-950 focus:ring-2 focus:ring-bakery-500 rounded-2xl p-4 pl-8 text-sm font-black shadow-inner" required />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="c_image" :value="__('Combo Display Image')" class="text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2" />
                            <input wire:model="image" type="file" id="c_image" class="block w-full text-xs font-bold text-stone-500 file:mr-4 file:py-3 file:px-6 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:uppercase file:tracking-widest file:bg-bakery-50 file:text-bakery-700 hover:file:bg-bakery-100 transition" />
                        </div>
                    </div>

                    <div class="space-y-6">
                        <x-input-label :value="__('Bundle Contents')" class="text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2" />
                        <div class="bg-stone-50/50 dark:bg-zinc-950 rounded-[2rem] p-6 border border-stone-100 dark:border-stone-800 shadow-inner max-h-[300px] overflow-y-auto space-y-3">
                            @foreach($allProducts as $product)
                                <div class="flex items-center justify-between p-3 bg-white dark:bg-zinc-900 rounded-2xl border border-stone-100 dark:border-stone-800 transition-all {{ ($productQuantities[$product->id] ?? 0) > 0 ? 'ring-2 ring-bakery-500' : '' }}">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-2 h-2 rounded-full {{ ($productQuantities[$product->id] ?? 0) > 0 ? 'bg-bakery-500 animate-pulse' : 'bg-stone-200' }}"></div>
                                        <span class="text-xs font-bold text-stone-700 dark:text-stone-300">{{ $product->name }}</span>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <button type="button" wire:click="updateQuantity({{ $product->id }}, -1)" class="w-8 h-8 flex items-center justify-center rounded-lg bg-stone-100 dark:bg-zinc-800 text-stone-500 hover:bg-red-50 hover:text-red-500 transition">-</button>
                                        <span class="text-xs font-black min-w-[20px] text-center {{ ($productQuantities[$product->id] ?? 0) > 0 ? 'text-bakery-600' : 'text-stone-400' }}">{{ $productQuantities[$product->id] ?? 0 }}</span>
                                        <button type="button" wire:click="updateQuantity({{ $product->id }}, 1)" class="w-8 h-8 flex items-center justify-center rounded-lg bg-stone-100 dark:bg-zinc-800 text-stone-500 hover:bg-green-50 hover:text-green-500 transition">+</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('selectedProducts')" class="mt-2" />
                    </div>
                </div>

                <div class="md:col-span-2">
                    <x-input-label for="c_desc" :value="__('Description')" class="text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2" />
                    <textarea wire:model="description" id="c_desc" class="block w-full border-stone-100 dark:border-stone-800 dark:bg-zinc-950 focus:ring-2 focus:ring-bakery-500 rounded-2xl p-5 text-sm font-medium shadow-inner" placeholder="Describe the value of this combo..."></textarea>
                </div>

                <!-- Smart Summary -->
                <div class="bg-bakery-50 dark:bg-bakery-950/20 p-8 rounded-[2rem] border border-bakery-100 dark:border-bakery-900/30">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div class="space-y-1">
                            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-stone-400">Regular Total Value</p>
                            <p class="text-2xl font-black text-stone-400 italic line-through tracking-tighter">₱{{ number_format($this->regularTotal, 2) }}</p>
                        </div>
                        <div class="h-10 w-px bg-bakery-200 dark:bg-bakery-800 hidden md:block"></div>
                        <div class="space-y-1 text-right md:text-left">
                            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-bakery-600">Savings To Customer</p>
                            <p class="text-2xl font-black text-bakery-600 italic tracking-tighter">
                                ₱{{ number_format(max(0, $this->regularTotal - $this->price), 2) }}
                                <span class="text-sm ml-1 opacity-70">({{ $this->regularTotal > 0 ? round((($this->regularTotal - $this->price) / $this->regularTotal) * 100) : 0 }}%)</span>
                            </p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" wire:model="is_active" class="sr-only peer">
                                <div class="w-11 h-6 bg-stone-200 peer-focus:outline-none rounded-full peer dark:bg-zinc-800 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-zinc-600 peer-checked:bg-bakery-600"></div>
                                <span class="ms-3 text-xs font-black uppercase tracking-widest text-stone-500">Active</span>
                            </label>
                            <button type="submit" class="btn-premium !py-4 !px-10 italic tracking-wide">
                                {{ $isEditing ? 'Update Bundle' : 'Create Bundle' }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- List Section -->
    <div>
        <h3 class="text-xl font-black text-stone-800 dark:text-stone-100 italic tracking-tight mb-6">Active Bundles</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @foreach($combos as $combo)
                <div class="card-premium p-6 group transition-all hover:shadow-2xl hover:-translate-y-1 relative">
                    <div class="flex items-start space-x-5">
                        <div class="relative w-20 h-20 flex-shrink-0">
                            @if($combo->image)
                                <img src="{{ Storage::url($combo->image) }}" class="w-full h-full object-cover rounded-2xl shadow-lg" alt="">
                            @endif
                            @if($combo->savings > 0)
                                <div class="absolute -top-2 -right-2 bg-bakery-600 text-white text-[8px] font-black uppercase tracking-widest px-2 py-1 rounded-full shadow-lg">
                                    SAVE ₱{{ round($combo->savings) }}
                                </div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h4 class="font-black text-stone-800 dark:text-stone-100 text-lg leading-tight">{{ $combo->name }}</h4>
                            <div class="flex items-center space-x-2 mt-1">
                                <span class="text-bakery-600 font-black text-sm italic">₱{{ number_format($combo->price, 2) }}</span>
                                <span class="text-stone-400 font-bold text-[10px] line-through">₱{{ number_format($combo->regular_price, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-2">
                        @foreach($combo->products as $p)
                            <span class="text-[9px] font-black uppercase tracking-tighter bg-stone-50 dark:bg-zinc-900 text-stone-500 px-3 py-1.5 rounded-xl border border-stone-100 dark:border-stone-800">
                                {{ $p->pivot->quantity }}x {{ $p->name }}
                            </span>
                        @endforeach
                    </div>

                    <div class="mt-8 flex items-center justify-between pt-4 border-t border-stone-100 dark:border-stone-800">
                        <button wire:click="editCombo({{ $combo->id }})" class="text-[10px] font-black uppercase tracking-widest text-blue-500 hover:text-blue-600 transition">Update</button>
                        <button onclick="confirm('Are you sure? This bundle will be removed.') || event.stopImmediatePropagation()" wire:click="deleteCombo({{ $combo->id }})" class="text-[10px] font-black uppercase tracking-widest text-red-400 hover:text-red-500 transition">Delete</button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
