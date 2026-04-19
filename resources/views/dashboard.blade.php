<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden">
                <div class="text-gray-900 dark:text-gray-100">
                    @if(auth()->user()->is_admin)
                        <div class="space-y-12">
                            <livewire:admin.announcement-manager />

                            <section>
                                <h3 class="text-2xl font-black mb-8 text-stone-800 dark:text-stone-100 italic tracking-tight flex items-center">
                                    <span class="w-8 h-8 rounded-xl bg-bakery-600 text-white flex items-center justify-center mr-3 shadow-lg shadow-bakery-600/20">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z" /></svg>
                                    </span>
                                    Business Dashboard
                                </h3>
                                <livewire:admin.analytics-dashboard />
                            </section>
                            
                            <div class="card-premium p-8">
                                <livewire:admin.order-manager />
                            </div>

                            <div class="card-premium p-8">
                                <h3 class="text-xl font-black mb-6 text-bakery-600 italic uppercase tracking-widest text-[10px]">Administrative Controls</h3>
                                <div class="space-y-10">
                                    <section>
                                        <h4 class="text-lg font-black text-stone-800 dark:text-stone-200 mb-4">User Approvals</h4>
                                        <livewire:admin.users-approval />
                                    </section>
                                    
                                    <section class="pt-8 border-t border-stone-100 dark:border-stone-800">
                                        <h4 class="text-lg font-black text-stone-800 dark:text-stone-200 mb-4">Product Catalog</h4>
                                        <livewire:admin.product-manager />
                                    </section>

                                    <section class="pt-8 border-t border-stone-100 dark:border-stone-800">
                                        <h4 class="text-lg font-black text-stone-800 dark:text-stone-200 mb-4">Combo Builder</h4>
                                        <livewire:admin.combo-manager />
                                    </section>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="space-y-8">
                            @if(auth()->user()->verification_status === 'pending')
                                <div class="card-premium p-10 text-center animate-pulse">
                                    <div class="mb-6 inline-flex p-4 bg-bakery-100 dark:bg-bakery-900/30 rounded-full text-bakery-600">
                                        <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    </div>
                                    <h4 class="text-2xl font-black text-stone-800 dark:text-stone-100 italic">Verification in Progress</h4>
                                    <p class="text-stone-500 mt-4 max-w-sm mx-auto">We're reviewing your identity proof. You'll be able to place orders once verified!</p>
                                </div>
                            @elseif(auth()->user()->verification_status === 'rejected')
                                <div class="card-premium p-10 text-center border-red-200">
                                    <h4 class="text-2xl font-black text-red-600 italic">Verification Rejected</h4>
                                    <p class="text-stone-500 mt-4">Please contact the shop owner to resolve this issues.</p>
                                </div>
                            @else
                                <livewire:shop-front />
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
