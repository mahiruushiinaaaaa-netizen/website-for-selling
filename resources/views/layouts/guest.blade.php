<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Lower Bala Bakery & Drinks') }}</title>
        <meta name="description" content="Premium breads, donuts, and refreshing drinks delivered in Lower Bala, Magsaysay.">
        <meta name="keywords" content="bakery, donuts, milk tea, Lower Bala, Magsaysay, Davao del Sur">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased selection:bg-bakery-200">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-stone-50 dark:bg-zinc-950 relative overflow-hidden">
            <!-- Decorative Background -->
            <div class="absolute inset-0 z-0">
                <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-bakery-200/30 rounded-full blur-[120px]"></div>
                <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-orange-200/20 rounded-full blur-[120px]"></div>
            </div>

            <div class="relative z-10 w-full flex flex-col items-center">
                <div>
                    <a href="/" wire:navigate class="flex flex-col items-center group">
                        <x-application-logo class="w-16 h-16 fill-current text-bakery-600 transition-transform group-hover:scale-110" />
                        <span class="mt-2 text-xl font-extrabold tracking-tight text-stone-800 dark:text-stone-200">Lower Bala Bakery</span>
                    </a>
                </div>

                <div class="w-full sm:max-w-md mt-6 px-8 py-10 card-premium">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
