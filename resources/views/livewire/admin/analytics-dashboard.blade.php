<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use Livewire\Volt\Component;
use Illuminate\Support\Facades\DB;

new class extends Component {
    protected $cachedStats = null;
    protected $cachedTopProducts = null;
    protected $cachedRecentRevenue = null;

    public function getStatsProperty()
    {
        if ($this->cachedStats) return $this->cachedStats;

        $this->cachedStats = [
            'total_revenue' => Order::where('status', 'delivered')->sum('total_amount'),
            'total_orders' => Order::count(),
            'delivered_orders' => Order::where('status', 'delivered')->count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
        ];

        return $this->cachedStats;
    }

    public function getTopProductsProperty()
    {
        if ($this->cachedTopProducts) return $this->cachedTopProducts;

        $this->cachedTopProducts = OrderItem::select('product_id', DB::raw('SUM(quantity) as total_sold'))
            ->whereNotNull('product_id')
            ->groupBy('product_id')
            ->orderBy('total_sold', 'desc')
            ->with('product')
            ->take(5)
            ->get();

        return $this->cachedTopProducts;
    }

    public function getRecentRevenueProperty()
    {
        if ($this->cachedRecentRevenue) return $this->cachedRecentRevenue;

        $this->cachedRecentRevenue = Order::where('status', 'delivered')
            ->where('created_at', '>=', now()->subDays(7))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_amount) as total'))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        return $this->cachedRecentRevenue;
    }
}; ?>

<div class="space-y-8">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="card-premium p-6">
            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-stone-400">Total Revenue</span>
            <p class="text-3xl font-black text-bakery-600 italic tracking-tighter mt-1">₱{{ number_format($this->stats['total_revenue'], 2) }}</p>
        </div>
        <div class="card-premium p-6">
            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-stone-400">Order Success</span>
            <p class="text-3xl font-black text-stone-800 dark:text-stone-100 italic tracking-tighter mt-1">{{ $this->stats['delivered_orders'] }}/{{ $this->stats['total_orders'] }}</p>
        </div>
        <div class="card-premium p-6 border-l-4 border-bakery-500">
            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-bakery-600">Active Queue</span>
            <p class="text-3xl font-black text-stone-800 dark:text-stone-100 italic tracking-tighter mt-1">{{ $this->stats['pending_orders'] }}</p>
        </div>
        <div class="card-premium p-6">
            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-stone-400">Avg. Order Value</span>
            @php $avg = $this->stats['delivered_orders'] > 0 ? $this->stats['total_revenue'] / $this->stats['delivered_orders'] : 0; @endphp
            <p class="text-3xl font-black text-stone-800 dark:text-stone-100 italic tracking-tighter mt-1">₱{{ number_format($avg, 2) }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="card-premium p-8">
            <h3 class="text-xl font-black text-stone-800 dark:text-stone-100 italic tracking-tight mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2 text-bakery-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                Revenue Trend (Last 7 Days)
            </h3>
            <div class="space-y-4">
                @forelse($this->recentRevenue as $day)
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-stone-500 uppercase tracking-widest">{{ date('M d (D)', strtotime($day->date)) }}</span>
                        <div class="flex-1 mx-4 h-2 bg-stone-50 dark:bg-zinc-900 rounded-full overflow-hidden">
                            @php $percent = $this->stats['total_revenue'] > 0 ? ($day->total / $this->stats['total_revenue']) * 100 : 0; @endphp
                            <div class="h-full bg-bakery-500 rounded-full" style="width: {{ max($percent * 5, 2) }}%"></div>
                        </div>
                        <span class="text-sm font-black text-stone-800 dark:text-stone-100 italic">₱{{ number_format($day->total, 2) }}</span>
                    </div>
                @empty
                    <p class="text-center py-10 text-stone-400 font-bold italic">No data yet</p>
                @endforelse
            </div>
        </div>

        <div class="card-premium p-8">
            <h3 class="text-xl font-black text-stone-800 dark:text-stone-100 italic tracking-tight mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2 text-bakery-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-7.714 2.143L11 21l-2.286-6.857L1 12l7.714-2.143L11 3z" /></svg>
                Best Selling Delights
            </h3>
            <div class="space-y-4">
                @forelse($this->topProducts as $top)
                    <div class="flex items-center justify-between bg-stone-50/50 dark:bg-zinc-900/30 p-4 rounded-2xl border border-stone-100 dark:border-stone-800">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-xl bg-bakery-50 flex items-center justify-center text-bakery-600 font-black">
                                #{{ $loop->iteration }}
                            </div>
                            <div>
                                <h4 class="text-sm font-black text-stone-800 dark:text-stone-100 italic tracking-tight">{{ $top->product->name }}</h4>
                                <p class="text-[9px] font-bold text-stone-400 uppercase tracking-widest">{{ $top->product->category->name }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-lg font-black text-bakery-600 italic tracking-tighter">{{ $top->total_sold }}</span>
                            <span class="block text-[8px] font-black text-stone-400 uppercase tracking-tighter">Sold</span>
                        </div>
                    </div>
                @empty
                    <p class="text-center py-10 text-stone-400 font-bold italic">No data yet</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
