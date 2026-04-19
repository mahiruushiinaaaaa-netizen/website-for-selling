<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;

new class extends Component {
    public $toasts = [];

    #[On('toast-show')]
    public function show($message, $type = 'info', $icon = null)
    {
        $id = uniqid();
        $this->toasts[$id] = [
            'message' => $message,
            'type' => $type,
            'id' => $id,
            'icon' => $icon ?? $this->getDefaultIcon($type)
        ];

        $this->dispatch('toast-added', id: $id);
    }

    private function getDefaultIcon($type)
    {
        return match($type) {
            'success' => 'check-circle',
            'error' => 'x-circle',
            'warning' => 'exclamation-triangle',
             default => 'info-circle'
        };
    }

    public function remove($id)
    {
        unset($this->toasts[$id]);
    }
}; ?>

<div class="fixed top-8 left-1/2 -translate-x-1/2 z-[100] w-full max-w-sm px-6 pointer-events-none">
    <div class="flex flex-col items-center space-y-3">
        @foreach($toasts as $toast)
            <div 
                x-data="{ show: true }" 
                x-init="setTimeout(() => { show = false; setTimeout(() => $wire.remove('{{ $toast['id'] }}'), 500) }, 5000)"
                x-show="show"
                x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0 -translate-y-8 scale-90"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="pointer-events-auto min-w-[300px] glass rounded-3xl p-4 shadow-2xl border-white/40 dark:border-white/5 flex items-center space-x-4 {{ $toast['type'] === 'success' ? 'bg-green-50/90 dark:bg-green-950/40 text-green-800' : ($toast['type'] === 'error' ? 'bg-red-50/90 dark:bg-red-950/40 text-red-800' : 'bg-bakery-50/90 dark:bg-bakery-950/40 text-bakery-800') }}"
            >
                <div class="flex-shrink-0">
                    @if($toast['type'] === 'success')
                        <svg class="w-6 h-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    @elseif($toast['type'] === 'error')
                        <svg class="w-6 h-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    @else
                        <svg class="w-6 h-6 text-bakery-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    @endif
                </div>
                <div class="flex-1">
                    <p class="text-sm font-black italic tracking-tight">{{ $toast['message'] }}</p>
                </div>
                <button @click="show = false" class="text-stone-400 hover:text-stone-600">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
        @endforeach
    </div>
</div>
