@extends('layouts.app')

@section('title', 'Fashion Store - Belanja Fashion Online')

@section('content')
<section class="relative min-h-[640px] overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=1800&q=85"
            alt="Koleksi fashion terbaru" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/85 via-slate-950/45 to-transparent"></div>
    </div>
    <div class="relative min-h-[640px] flex items-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-white">
            <div class="max-w-2xl">
                <p class="mb-5 inline-flex rounded-full border border-white/25 bg-white/10 px-4 py-2 text-sm font-semibold backdrop-blur">Koleksi siap pakai untuk gaya harian</p>
                <h1 class="text-5xl md:text-7xl font-extrabold leading-none tracking-tight">Fashion Store</h1>
                <p class="mt-6 max-w-xl text-lg leading-8 text-white/85">Temukan pilihan outfit terbaru, produk promo, dan koleksi favorit dalam pengalaman belanja yang cepat, rapi, dan mudah dipakai.</p>
                <div class="mt-8 flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center rounded-lg bg-white px-6 py-3 text-sm font-bold text-slate-950 hover:bg-rose-50 transition">
                        Belanja Sekarang
                    </a>
                    <a href="#koleksi" class="inline-flex items-center justify-center rounded-lg border border-white/40 px-6 py-3 text-sm font-bold text-white hover:bg-white/10 transition">
                        Lihat Koleksi
                    </a>
                </div>
                <div class="mt-10 grid max-w-lg grid-cols-3 gap-4 text-sm text-white/80">
                    <div><span class="block text-2xl font-extrabold text-white">{{ $categories->count() }}+</span>Kategori</div>
                    <div><span class="block text-2xl font-extrabold text-white">{{ $featuredProducts->count() }}+</span>Unggulan</div>
                    <div><span class="block text-2xl font-extrabold text-white">{{ $newArrivals->count() }}+</span>Baru</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="koleksi" class="py-16 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between mb-10">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.2em] text-rose-600">Kategori</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-950">Belanja berdasarkan kebutuhan</h2>
            </div>
            <a href="{{ route('products.index') }}" class="text-sm font-bold text-slate-700 hover:text-rose-600">Lihat semua produk</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @forelse($categories->take(4) as $category)
            <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="relative group overflow-hidden rounded-lg bg-slate-900">
                <img src="{{ $category->image ?? 'https://via.placeholder.com/400x500' }}"
                    alt="{{ $category->name }}" class="w-full h-80 object-cover opacity-85 group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 to-transparent flex items-end p-6">
                    <div class="text-white">
                        <h3 class="text-2xl font-extrabold">{{ $category->name }}</h3>
                        <p class="mt-1 text-sm text-white/80">{{ $category->products_count }} produk</p>
                    </div>
                </div>
            </a>
            @empty
            <div class="col-span-full rounded-lg border border-dashed border-stone-300 bg-white p-8 text-center text-slate-600">Kategori akan tampil setelah data produk ditambahkan.</div>
            @endforelse
        </div>
    </div>
</section>

<section class="py-16 sm:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between mb-10">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.2em] text-rose-600">Pilihan terbaik</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-950">Produk unggulan</h2>
            </div>
            <a href="{{ route('products.index') }}" class="text-sm font-bold text-slate-700 hover:text-rose-600">Jelajahi katalog</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($featuredProducts as $product)
            <article class="group overflow-hidden rounded-lg border border-stone-200 bg-white">
                <a href="{{ route('products.show', $product->slug) }}" class="relative block overflow-hidden bg-stone-100">
                    <img src="{{ $product->image ?? 'https://via.placeholder.com/400x500' }}"
                        alt="{{ $product->name }}" class="h-80 w-full object-cover group-hover:scale-105 transition duration-500">
                    @if($product->is_on_sale)
                    <span class="absolute left-3 top-3 rounded-full bg-rose-600 px-3 py-1 text-xs font-bold text-white">-{{ $product->discount_percentage }}%</span>
                    @endif
                </a>
                <div class="p-4">
                    <p class="text-xs font-bold uppercase tracking-wide text-slate-400">{{ $product->category?->name ?? 'Fashion' }}</p>
                    <h3 class="mt-2 min-h-12 font-bold text-slate-950">{{ $product->name }}</h3>
                    <div class="mt-3 flex items-end justify-between gap-3">
                        <p class="font-extrabold text-rose-600">Rp {{ number_format($product->final_price, 0, ',', '.') }}</p>
                        <a href="{{ route('products.show', $product->slug) }}" class="text-sm font-bold text-slate-700 hover:text-rose-600">Detail</a>
                    </div>
                </div>
            </article>
            @empty
            <div class="col-span-full rounded-lg border border-dashed border-stone-300 bg-stone-50 p-8 text-center text-slate-600">Produk unggulan belum tersedia.</div>
            @endforelse
        </div>
    </div>
</section>

<section class="bg-slate-950 py-14 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-sm font-bold uppercase tracking-[0.2em] text-rose-300">Promo aktif</p>
            <h2 class="mt-2 text-3xl font-extrabold tracking-tight">Diskon pilihan hingga 50%</h2>
            <p class="mt-3 max-w-2xl text-white/70">Cari produk sale dan item terbaru untuk melengkapi koleksi pelanggan tanpa proses yang berbelit.</p>
        </div>
        <a href="{{ route('products.index', ['sort' => 'latest']) }}" class="inline-flex items-center justify-center rounded-lg bg-white px-6 py-3 text-sm font-bold text-slate-950 hover:bg-rose-50 transition">
            Belanja Promo
        </a>
    </div>
</section>

<section class="py-16 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10">
            <p class="text-sm font-bold uppercase tracking-[0.2em] text-rose-600">Terbaru</p>
            <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-950">New arrivals</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($newArrivals as $product)
            <a href="{{ route('products.show', $product->slug) }}" class="group block overflow-hidden rounded-lg border border-stone-200 bg-white">
                <img src="{{ $product->image ?? 'https://via.placeholder.com/400x500' }}" alt="{{ $product->name }}" class="h-64 w-full object-cover group-hover:scale-105 transition duration-500">
                <div class="p-4">
                    <h3 class="font-bold text-slate-950">{{ $product->name }}</h3>
                    <p class="mt-2 font-extrabold text-rose-600">Rp {{ number_format($product->final_price, 0, ',', '.') }}</p>
                </div>
            </a>
            @empty
            <div class="col-span-full rounded-lg border border-dashed border-stone-300 bg-white p-8 text-center text-slate-600">Produk terbaru belum tersedia.</div>
            @endforelse
        </div>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-3xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-extrabold tracking-tight text-slate-950">Dapatkan kabar koleksi terbaru</h2>
        <p class="mt-3 text-slate-600">Form ini siap dihubungkan ke layanan email marketing saat toko masuk tahap produksi.</p>
        <form class="mt-8 flex flex-col sm:flex-row gap-3">
            <input type="email" placeholder="email@contoh.com" class="flex-1 rounded-lg border-stone-300 px-4 py-3 focus:border-rose-500 focus:ring-rose-500">
            <button class="rounded-lg bg-slate-950 px-6 py-3 text-sm font-bold text-white hover:bg-rose-600 transition">Berlangganan</button>
        </form>
    </div>
</section>
@endsection
