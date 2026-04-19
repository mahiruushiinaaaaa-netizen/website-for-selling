<?php

use App\Models\Product;
use App\Models\Category;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;

new class extends Component {
    use WithFileUploads;

    public $products;
    public $categories;
    
    // Form fields
    public $productId;
    public $name = '';
    public $category_id;
    public $description = '';
    public $price = 0;
    public $image;
    public $stock = 0;
    public $track_stock = false;
    public $is_active = true;

    public $isEditing = false;

    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $this->products = Product::with('category')->get();
        $this->categories = Category::all();
    }

    public function editProduct($id)
    {
        $product = Product::findOrFail($id);
        $this->productId = $product->id;
        $this->name = $product->name;
        $this->category_id = $product->category_id;
        $this->description = $product->description;
        $this->price = $product->price;
        $this->stock = $product->stock;
        $this->track_stock = (bool)$product->track_stock;
        $this->is_active = $product->is_active;
        $this->isEditing = true;
    }

    public function saveProduct()
    {
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => $this->isEditing ? 'nullable|image|max:2048' : 'required|image|max:2048',
            'stock' => 'required|integer|min:0',
            'track_stock' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $data = [
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'category_id' => $this->category_id,
            'price' => $this->price,
            'description' => $this->description,
            'stock' => $this->stock,
            'track_stock' => $this->track_stock,
            'is_active' => $this->is_active,
        ];

        if ($this->image) {
            $data['image'] = $this->image->store('products', 'public');
        }

        if ($this->isEditing) {
            Product::find($this->productId)->update($data);
        } else {
            Product::create($data);
        }

        $this->resetForm();
        $this->loadData();
        $this->dispatch('product-saved');
        $this->dispatch('toast-show', message: 'Product updated successfully!', type: 'success');
    }

    public function resetForm()
    {
        $this->reset(['productId', 'name', 'category_id', 'description', 'price', 'image', 'stock', 'track_stock', 'isEditing']);
        $this->is_active = true;
    }

    public function deleteProduct($id)
    {
        Product::find($id)->delete();
        $this->loadData();
    }
}; ?>

<div class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow-md mt-8">
    <h2 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-200">Product Management</h2>

    <!-- Form Section -->
    <div class="mb-8 p-4 border dark:border-gray-700 rounded bg-gray-50 dark:bg-gray-900/50">
        <h3 class="text-lg font-semibold mb-4">{{ $isEditing ? 'Edit Product' : 'Add New Product' }}</h3>
        <form wire:submit.prevent="saveProduct" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-input-label for="p_name" :value="__('Product Name')" />
                <x-text-input wire:model="name" id="p_name" class="block mt-1 w-full" type="text" required />
            </div>
            <div>
                <x-input-label for="p_category" :value="__('Category')" />
                <select wire:model="category_id" id="p_category" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                    <option value="">Select Category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label for="p_price" :value="__('Price')" />
                <x-text-input wire:model="price" id="p_price" class="block mt-1 w-full" type="number" step="0.01" required />
            </div>
            <div>
                <x-input-label for="p_image" :value="__('Product Image')" />
                <input wire:model="image" type="file" id="p_image" class="block mt-1 w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" />
            </div>
            <div>
                <x-input-label for="p_stock" :value="__('Current Stock')" />
                <x-text-input wire:model="stock" id="p_stock" class="block mt-1 w-full" type="number" required />
            </div>
            <div class="flex items-center space-x-4">
                <label class="flex items-center mt-6">
                    <input type="checkbox" wire:model="track_stock" class="rounded border-gray-300 text-bakery-600 shadow-sm focus:ring-bakery-500">
                    <span class="ms-2 text-sm text-gray-600 dark:text-gray-400 font-bold uppercase tracking-widest text-[10px]">Track Inventory</span>
                </label>
            </div>
            <div class="md:col-span-2">
                <x-input-label for="p_desc" :value="__('Description')" />
                <textarea wire:model="description" id="p_desc" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"></textarea>
            </div>
            <div class="flex items-center space-x-4 md:col-span-2">
                <label class="flex items-center">
                    <input type="checkbox" wire:model="is_active" class="rounded border-gray-300 text-bakery-600 shadow-sm focus:ring-bakery-500">
                    <span class="ms-2 text-sm text-gray-600 dark:text-gray-400 font-bold uppercase tracking-widest text-[10px]">Available in Shop</span>
                </label>
                <div class="flex space-x-3">
                    <button type="submit" class="btn-premium px-8 py-2 text-xs italic">{{ $isEditing ? 'Update Item' : 'Add to Menu' }}</button>
                    @if($isEditing)
                        <button type="button" wire:click="resetForm" class="text-[10px] font-black uppercase tracking-widest text-stone-400 hover:text-stone-600 transition">Cancel</button>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- List Section -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b dark:border-gray-700">
                    <th class="py-2 px-4">Image</th>
                    <th class="py-2 px-4">Name</th>
                    <th class="py-2 px-4 uppercase tracking-widest text-[9px] font-black text-stone-400">Category</th>
                    <th class="py-2 px-4 uppercase tracking-widest text-[9px] font-black text-stone-400">Price</th>
                    <th class="py-2 px-4 uppercase tracking-widest text-[9px] font-black text-stone-400">Stock</th>
                    <th class="py-2 px-4 uppercase tracking-widest text-[9px] font-black text-stone-400">Status</th>
                    <th class="py-2 px-4 uppercase tracking-widest text-[9px] font-black text-stone-400">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-900 transition">
                        <td class="py-3 px-4">
                            @if($product->image)
                                <img src="{{ Storage::url($product->image) }}" class="h-12 w-12 object-cover rounded" alt="">
                            @endif
                        </td>
                        <td class="py-3 px-4 text-gray-800 dark:text-gray-200 font-medium">{{ $product->name }}</td>
                        <td class="py-3 px-4 text-stone-500 font-bold text-xs">{{ $product->category->name }}</td>
                        <td class="py-3 px-4 text-bakery-600 font-black italic">₱{{ number_format($product->price, 2) }}</td>
                        <td class="py-3 px-4">
                            @if($product->track_stock)
                                <span class="px-2 py-1 rounded-lg text-[10px] font-black {{ $product->stock <= 5 ? 'bg-red-50 text-red-600' : 'bg-bakery-50 text-bakery-600' }}">
                                    {{ $product->stock }} Left
                                </span>
                            @else
                                <span class="text-[10px] font-black text-stone-300 uppercase italic">Unlimited</span>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-1 text-[9px] font-black uppercase tracking-widest rounded-lg {{ $product->is_active ? 'bg-green-50 text-green-700 border border-green-100' : 'bg-red-50 text-red-700 border border-red-100' }}">
                                {{ $product->is_active ? 'Live' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <div class="flex space-x-3">
                                <button wire:click="editProduct({{ $product->id }})" class="text-blue-600 hover:text-blue-800 font-black text-[10px] uppercase tracking-widest">Edit</button>
                                <button onclick="confirm('Are you sure?') || event.stopImmediatePropagation()" wire:click="deleteProduct({{ $product->id }})" class="text-red-600 hover:text-red-800 font-black text-[10px] uppercase tracking-widest">Delete</button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
