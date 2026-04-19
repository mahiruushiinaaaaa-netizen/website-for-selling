<?php

use App\Models\Announcement;
use Livewire\Volt\Component;

new class extends Component {
    public $content = '';
    public $activeAnnouncement;

    public function mount()
    {
        $this->loadAnnouncement();
    }

    public function loadAnnouncement()
    {
        $this->activeAnnouncement = Announcement::where('is_active', true)->latest()->first();
        $this->content = $this->activeAnnouncement ? $this->activeAnnouncement->content : '';
    }

    public function save()
    {
        $this->validate([
            'content' => 'required|string|max:255',
        ]);

        // Deactivate old ones
        Announcement::where('is_active', true)->update(['is_active' => false]);

        Announcement::create([
            'content' => $this->content,
            'is_active' => true,
            'type' => 'info'
        ]);

        $this->loadAnnouncement();
        $this->dispatch('toast-show', message: 'Announcement updated!', type: 'success');
    }

    public function clear()
    {
        Announcement::where('is_active', true)->update(['is_active' => false]);
        $this->content = '';
        $this->loadAnnouncement();
        $this->dispatch('toast-show', message: 'Announcement cleared', type: 'info');
    }
}; ?>

<div class="card-premium p-6">
    <div class="flex items-center space-x-3 mb-6">
        <div class="w-10 h-10 rounded-2xl bg-amber-50 dark:bg-amber-900/20 flex items-center justify-center text-amber-600">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" /></svg>
        </div>
        <h3 class="text-xl font-black text-stone-800 dark:text-stone-100 italic tracking-tight">Barangay News & Specials</h3>
    </div>

    <form wire:submit.prevent="save" class="space-y-4">
        <textarea 
            wire:model="content" 
            placeholder="e.g. Fresh Pandesal ready in 10 minutes!" 
            class="block w-full border-stone-100 dark:border-stone-800 dark:bg-zinc-950 focus:ring-2 focus:ring-bakery-500 rounded-2xl p-4 text-sm font-medium shadow-inner min-h-[100px]"
        ></textarea>
        
        <div class="flex items-center space-x-3">
            <button type="submit" class="btn-premium !py-3 !px-8 italic tracking-wide text-xs">Post Announcement</button>
            <button type="button" wire:click="clear" class="text-[10px] font-black uppercase tracking-widest text-stone-400 hover:text-red-500 transition">Clear Current</button>
        </div>
    </form>
</div>
