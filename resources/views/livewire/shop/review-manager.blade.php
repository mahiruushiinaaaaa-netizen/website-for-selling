<?php

use App\Models\Review;
use App\Models\Product;
use Livewire\Volt\Component;

new class extends Component {
    public $productId;
    public $rating = 5;
    public $comment = '';
    public $showForm = false;

    public function mount($productId)
    {
        $this->productId = $productId;
    }

    public function submitReview()
    {
        $this->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        Review::updateOrCreate(
            ['user_id' => auth()->id(), 'product_id' => $this->productId],
            ['rating' => $this->rating, 'comment' => $this->comment, 'is_verified' => true]
        );

        $this->showForm = false;
        $this->dispatch('toast-show', message: 'Thank you for your review!', type: 'success');
        $this->dispatch('review-submitted');
    }
}; ?>

<div>
    @if($showForm)
        <div class="mt-4 p-4 bg-stone-50 dark:bg-zinc-900 rounded-2xl border border-stone-100 dark:border-stone-800 animate-in fade-in slide-in-from-top-2">
            <div class="flex items-center space-x-2 mb-4">
                @foreach(range(1, 5) as $i)
                    <button wire:click="$set('rating', {{ $i }})" class="focus:outline-none transition-transform active:scale-90">
                        <svg class="w-6 h-6 {{ $rating >= $i ? 'text-bakery-500' : 'text-stone-300' }}" fill="{{ $rating >= $i ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.175 0l-3.976 2.888c-.783.57-1.838-.197-1.539-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                        </svg>
                    </button>
                @endforeach
            </div>
            <textarea 
                wire:model="comment" 
                placeholder="How was it? Let your neighbors know!" 
                class="w-full bg-white dark:bg-zinc-950 border-stone-100 dark:border-stone-800 rounded-xl p-3 text-xs font-medium focus:ring-2 focus:ring-bakery-500 shadow-inner min-h-[80px]"
            ></textarea>
            <div class="flex justify-end space-x-2 mt-4">
                <button wire:click="$set('showForm', false)" class="text-[10px] font-black uppercase tracking-widest text-stone-400">Cancel</button>
                <button wire:click="submitReview" class="btn-premium !py-2 !px-6 italic text-[10px]">Send Review</button>
            </div>
        </div>
    @else
        <button wire:click="$set('showForm', true)" class="mt-2 text-[10px] font-black uppercase tracking-widest text-bakery-600 hover:text-bakery-700 transition flex items-center">
            <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.175 0l-3.976 2.888c-.783.57-1.838-.197-1.539-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" /></svg>
            Review This Treat
        </button>
    @endif
</div>
