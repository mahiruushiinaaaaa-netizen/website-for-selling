<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Lower Bala Bakery & Drinks</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:400,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Outfit', sans-serif; }
            .glass { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); }
        </style>
    </head>
    <body class="antialiased font-sans">
        <!-- Hero Section -->
        <div class="relative min-h-screen flex flex-col items-center justify-center overflow-hidden">
            <!-- Decorative Background -->
            <div class="absolute inset-0 z-0">
                <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-bakery-200/30 rounded-full blur-[120px]"></div>
                <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-orange-200/20 rounded-full blur-[120px]"></div>
            </div>

            <div class="relative z-10 w-full max-w-4xl px-6 text-center">
                <div class="inline-block px-4 py-1.5 mb-6 text-[10px] font-black tracking-[0.2em] text-bakery-700 uppercase bg-bakery-100 rounded-full dark:bg-bakery-900/30 dark:text-bakery-400">
                    Lower Bala, Magsaysay
                </div>
                
                <h1 class="text-6xl md:text-8xl font-black mb-6 tracking-tight leading-tight italic">
                    Freshness You Can <span class="bg-gradient-to-r from-bakery-600 to-orange-500 bg-clip-text text-transparent">Taste</span>
                </h1>
                
                <p class="text-lg md:text-xl text-stone-500 dark:text-stone-400 mb-10 max-w-2xl mx-auto leading-relaxed font-medium">
                    Premium breads, donuts, and refreshing milk tea mixes delivered right to your doorstep.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="w-full sm:w-auto btn-premium !px-10 !py-5 text-xl italic tracking-wide">
                            Go to Shop
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="w-full sm:w-auto btn-premium !px-10 !py-5 text-xl italic tracking-wide">
                            Join & Order Now
                        </a>
                        <a href="{{ route('login') }}" class="text-lg font-black text-stone-400 hover:text-bakery-600 transition tracking-tight">
                            Login to Account
                        </a>
                    @endauth
                </div>

                <!-- Featured Categories Preview -->
                <div class="mt-20 grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="p-4 bg-white dark:bg-stone-900 rounded-3xl shadow-sm border border-stone-100 dark:border-stone-800">
                        <span class="text-3xl">🥐</span>
                        <h3 class="font-bold mt-2">Breads</h3>
                    </div>
                    <div class="p-4 bg-white dark:bg-stone-900 rounded-3xl shadow-sm border border-stone-100 dark:border-stone-800">
                        <span class="text-3xl">🍩</span>
                        <h3 class="font-bold mt-2">Donuts</h3>
                    </div>
                    <div class="p-4 bg-white dark:bg-stone-900 rounded-3xl shadow-sm border border-stone-100 dark:border-stone-800">
                        <span class="text-3xl">🧋</span>
                        <h3 class="font-bold mt-2">Milk Tea</h3>
                    </div>
                    <div class="p-4 bg-white dark:bg-stone-900 rounded-3xl shadow-sm border border-stone-100 dark:border-stone-800">
                        <span class="text-3xl">🥤</span>
                        <h3 class="font-bold mt-2">Soda Mix</h3>
                    </div>
                </div>
            </div>
        </div>

        <footer class="py-10 text-center text-sm text-stone-500 border-t border-stone-100 dark:border-stone-800">
            &copy; {{ date('Y') }} Lower Bala Bakery & Drinks. Handcrafted in Davao del Sur.
        </footer>
    </body>
</html>
