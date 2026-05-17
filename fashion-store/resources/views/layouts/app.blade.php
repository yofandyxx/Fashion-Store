<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Fashion Store'))</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')
    </head>
    <body class="font-sans antialiased text-slate-900">
        <div class="min-h-screen bg-stone-50">
            @include('layouts.navigation')

            @php
                $navCategories = isset($categories)
                    ? $categories
                    : (\Illuminate\Support\Facades\Schema::hasTable('categories')
                        ? \App\Models\Category::query()
                            ->where('is_active', true)
                            ->with('children.children')
                            ->orderBy('sort_order')
                            ->get()
                        : collect());
            @endphp

            @if($navCategories->isNotEmpty())
                <div class="hidden md:block bg-white/95 border-b border-stone-200">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="flex gap-8 overflow-x-auto no-scrollbar">
                            @foreach($navCategories->where('level', 0) as $category)
                                <div class="relative group py-3">
                                    <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                                       class="text-sm font-semibold text-slate-600 hover:text-rose-600 whitespace-nowrap transition">
                                        {{ $category->name }}
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            @isset($header)
                <header class="bg-white border-b border-stone-200">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main>
                @hasSection('content')
                    @yield('content')
                @else
                    {{ $slot ?? '' }}
                @endif
            </main>

            <footer class="border-t border-stone-200 bg-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid gap-8 md:grid-cols-[1.5fr_1fr_1fr]">
                    <div>
                        <a href="{{ route('home') }}" class="text-xl font-extrabold tracking-tight text-slate-950">Fashion Store</a>
                        <p class="mt-3 max-w-md text-sm leading-6 text-slate-600">Kurasi fashion harian dengan proses belanja yang sederhana, aman, dan siap dipakai untuk kebutuhan toko online.</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-950">Belanja</h3>
                        <div class="mt-3 space-y-2 text-sm">
                            <a href="{{ route('products.index') }}" class="block text-slate-600 hover:text-rose-600">Semua produk</a>
                            @auth
                                <a href="{{ route('orders.index') }}" class="block text-slate-600 hover:text-rose-600">Pesanan saya</a>
                                <a href="{{ route('wishlist') }}" class="block text-slate-600 hover:text-rose-600">Wishlist</a>
                            @endauth
                        </div>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-950">Layanan</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-600">Pembayaran aman, katalog responsif, dan riwayat pesanan untuk pelanggan terdaftar.</p>
                    </div>
                </div>
            </footer>
        </div>

        @stack('scripts')
    </body>
</html>
