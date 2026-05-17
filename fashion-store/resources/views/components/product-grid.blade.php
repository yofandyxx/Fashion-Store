<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
    @forelse($products as $product)
        <article class="group overflow-hidden rounded-lg border border-stone-200 bg-white">
            <a href="{{ route('products.show', $product->slug) }}" class="relative block overflow-hidden bg-stone-100">
                <img src="{{ $product->image ?? 'https://via.placeholder.com/400x500' }}" alt="{{ $product->name }}" class="h-72 w-full object-cover group-hover:scale-105 transition duration-500">
                @if($product->is_on_sale)
                    <span class="absolute left-3 top-3 rounded-full bg-rose-600 px-3 py-1 text-xs font-bold text-white">-{{ $product->discount_percentage }}%</span>
                @endif
            </a>
            <div class="p-4">
                <p class="text-xs font-bold uppercase tracking-wide text-slate-400">{{ $product->category?->name ?? 'Fashion' }}</p>
                <h3 class="mt-2 min-h-12 font-bold leading-6 text-slate-950">{{ $product->name }}</h3>
                <div class="mt-3 flex items-end justify-between gap-3">
                    <div>
                        @if($product->is_on_sale)
                            <p class="text-xs text-slate-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        @endif
                        <p class="font-extrabold text-rose-600">Rp {{ number_format($product->final_price, 0, ',', '.') }}</p>
                    </div>
                    <a href="{{ route('products.show', $product->slug) }}" class="rounded-lg border border-stone-200 px-3 py-2 text-sm font-bold text-slate-700 hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700 transition">Detail</a>
                </div>
            </div>
        </article>
    @empty
        <div class="col-span-full rounded-lg border border-dashed border-stone-300 bg-white p-10 text-center">
            <h3 class="text-lg font-extrabold text-slate-950">Produk tidak ditemukan</h3>
            <p class="mt-2 text-sm text-slate-600">Coba ubah kata kunci, kategori, atau rentang harga.</p>
            <a href="{{ route('products.index') }}" class="mt-5 inline-flex rounded-lg bg-slate-950 px-5 py-2.5 text-sm font-bold text-white hover:bg-rose-600 transition">Reset pencarian</a>
        </div>
    @endforelse
</div>

<div class="mt-8">
    {{ $products->withQueryString()->links() }}
</div>
