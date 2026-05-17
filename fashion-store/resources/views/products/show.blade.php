<x-app-layout>
    <x-slot name="header">
        <div>
            <a href="{{ route('products.index') }}" class="text-sm font-bold text-rose-600 hover:text-rose-700">Kembali ke katalog</a>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-950">{{ $product->name }}</h1>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid gap-8 lg:grid-cols-2">
            <div class="overflow-hidden rounded-lg border border-stone-200 bg-white">
                <img src="{{ $product->image ?? 'https://via.placeholder.com/600x700' }}" alt="{{ $product->name }}" class="aspect-[4/5] w-full object-cover">
            </div>
            <div class="rounded-lg border border-stone-200 bg-white p-6 lg:p-8">
                <p class="text-sm font-bold uppercase tracking-wide text-slate-400">{{ $product->category?->name ?? 'Fashion' }}</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-950">{{ $product->name }}</h2>
                <div class="mt-4 flex flex-wrap items-center gap-3">
                    @if($product->is_on_sale)
                        <span class="text-slate-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    @endif
                    <span class="text-3xl font-extrabold text-rose-600">Rp {{ number_format($product->final_price, 0, ',', '.') }}</span>
                </div>

                <div class="mt-5 flex flex-wrap gap-2 text-sm">
                    <span class="rounded-full bg-stone-100 px-3 py-1 font-semibold text-slate-700">{{ $product->stock_status }}</span>
                    @if($product->sku)
                        <span class="rounded-full bg-stone-100 px-3 py-1 font-semibold text-slate-700">SKU {{ $product->sku }}</span>
                    @endif
                </div>

                <p class="mt-6 leading-7 text-slate-600">{{ $product->description ?: 'Deskripsi produk belum tersedia.' }}</p>

                @if(!empty($product->sizes))
                    <div class="mt-6">
                        <h3 class="text-sm font-bold text-slate-950">Ukuran</h3>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach($product->sizes as $size)
                                <span class="grid h-10 min-w-10 place-items-center rounded-lg border border-stone-200 px-3 text-sm font-bold text-slate-700">{{ $size }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(!empty($product->colors))
                    <div class="mt-6">
                        <h3 class="text-sm font-bold text-slate-950">Warna</h3>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach($product->colors as $color)
                                <span class="rounded-full bg-stone-100 px-3 py-1 text-sm font-semibold text-slate-700">{{ $color }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @auth
                    <form method="POST" action="{{ route('cart.add') }}" class="mt-8 flex flex-col gap-3 sm:flex-row">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="number" name="quantity" value="1" min="1" max="{{ max($product->stock, 1) }}" class="w-28 rounded-lg border-stone-300 focus:border-rose-500 focus:ring-rose-500">
                        <button @disabled($product->stock < 1) class="rounded-lg bg-slate-950 px-6 py-3 text-sm font-bold text-white hover:bg-rose-600 disabled:cursor-not-allowed disabled:bg-slate-300 transition">Tambah ke keranjang</button>
                    </form>
                    <form method="POST" action="{{ route('wishlist.add') }}" class="mt-3">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button class="text-sm font-bold text-rose-600 hover:text-rose-700">Simpan ke wishlist</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="mt-8 inline-flex rounded-lg bg-slate-950 px-6 py-3 text-sm font-bold text-white hover:bg-rose-600 transition">Masuk untuk membeli</a>
                @endauth

                <div class="mt-8 grid gap-3 border-t border-stone-200 pt-6 text-sm text-slate-600 sm:grid-cols-3">
                    <div><span class="block font-bold text-slate-950">Aman</span>Checkout terlindungi</div>
                    <div><span class="block font-bold text-slate-950">Cepat</span>Proses pesanan ringkas</div>
                    <div><span class="block font-bold text-slate-950">Terlacak</span>Riwayat order tersedia</div>
                </div>
            </div>
        </div>

        @if($relatedProducts->isNotEmpty())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12">
                <h3 class="mb-5 text-2xl font-extrabold tracking-tight text-slate-950">Produk terkait</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $related)
                        <a href="{{ route('products.show', $related->slug) }}" class="group overflow-hidden rounded-lg border border-stone-200 bg-white">
                            <img src="{{ $related->image ?? 'https://via.placeholder.com/400x500' }}" alt="{{ $related->name }}" class="h-56 w-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="p-4">
                                <p class="font-bold text-slate-950">{{ $related->name }}</p>
                                <p class="mt-2 font-extrabold text-rose-600">Rp {{ number_format($related->final_price, 0, ',', '.') }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
