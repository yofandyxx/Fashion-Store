<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.2em] text-rose-600">Katalog</p>
                <h1 class="text-3xl font-extrabold tracking-tight text-slate-950">Semua Produk</h1>
            </div>
            <p class="text-sm text-slate-500">{{ $products->total() }} produk tersedia</p>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-8">

            <aside class="lg:w-1/4">
                <form method="GET" action="{{ route('products.index') }}" class="bg-white rounded-lg border border-stone-200 p-5 sticky top-28">
                    <div class="flex items-center justify-between">
                        <h2 class="font-extrabold text-slate-950">Filter</h2>
                        <a href="{{ route('products.index') }}" class="text-xs font-bold text-slate-500 hover:text-rose-600">Reset</a>
                    </div>

                    <div class="mt-6">
                        <h3 class="font-bold text-sm text-slate-950">Kategori</h3>

                        <ul class="mt-3 space-y-2">
                            <li>
                                <a href="{{ route('products.index') }}"
                                   class="block rounded-md px-3 py-2 text-sm font-semibold {{ request('category') ? 'text-slate-600 hover:bg-stone-50 hover:text-rose-600' : 'bg-slate-950 text-white' }}">
                                    Semua Produk
                                </a>
                            </li>

                            @foreach($categories->where('level', 0) as $category)
                            <li>
                                <details class="group">
                                    <summary class="cursor-pointer rounded-md px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-stone-50 hover:text-rose-600">
                                        {{ $category->name }}
                                    </summary>

                                    <ul class="pl-4 mt-2 space-y-1">
                                        @foreach($category->children as $child)
                                        <li>
                                            <a href="{{ route('products.index', ['category' => $child->slug]) }}"
                                               class="block rounded-md px-3 py-2 text-sm {{ request('category') === $child->slug ? 'bg-rose-50 font-bold text-rose-700' : 'text-slate-500 hover:bg-stone-50 hover:text-rose-600' }}">
                                                {{ $child->name }}
                                            </a>
                                        </li>
                                        @endforeach
                                    </ul>
                                </details>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="mt-6">
                        <h3 class="font-bold text-sm text-slate-950">Harga</h3>

                        <div class="mt-3 grid grid-cols-2 gap-3">
                            <label class="text-xs font-semibold text-slate-500">
                                Minimum
                                <input type="number" name="min_price" value="{{ request('min_price') }}" min="0" step="50000" placeholder="0" class="mt-1 w-full rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                            </label>
                            <label class="text-xs font-semibold text-slate-500">
                                Maksimum
                                <input type="number" name="max_price" value="{{ request('max_price') }}" min="0" step="50000" placeholder="5000000" class="mt-1 w-full rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                            </label>
                        </div>
                    </div>

                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="sort" value="{{ request('sort', 'latest') }}">

                    <button class="mt-6 w-full rounded-lg bg-slate-950 px-4 py-3 text-sm font-bold text-white hover:bg-rose-600 transition">
                        Terapkan Filter
                    </button>
                </form>
            </aside>

            <main class="lg:w-3/4">

                <div class="mb-6 rounded-lg border border-stone-200 bg-white p-4">
                    <div class="flex flex-col md:flex-row justify-between items-stretch md:items-center gap-3">

                        <form method="GET"
                              action="{{ route('products.index') }}"
                              class="flex flex-col sm:flex-row gap-3 w-full md:max-w-xl">

                            <input type="hidden" name="category" value="{{ request('category') }}">
                            <input type="hidden" name="min_price" value="{{ request('min_price') }}">
                            <input type="hidden" name="max_price" value="{{ request('max_price') }}">
                            <input type="hidden" name="sort" value="{{ request('sort', 'latest') }}">

                            <input type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Cari nama produk atau deskripsi..."
                                   class="w-full rounded-lg border-stone-300 px-4 py-2.5 text-sm focus:border-rose-500 focus:ring-rose-500">

                            <button class="rounded-lg bg-slate-950 px-5 py-2.5 text-sm font-bold text-white hover:bg-rose-600 transition">
                                Cari
                            </button>
                        </form>

                        <form method="GET" action="{{ route('products.index') }}">
                            <input type="hidden" name="category" value="{{ request('category') }}">
                            <input type="hidden" name="search" value="{{ request('search') }}">
                            <input type="hidden" name="min_price" value="{{ request('min_price') }}">
                            <input type="hidden" name="max_price" value="{{ request('max_price') }}">
                            <select name="sort"
                                    onchange="this.form.submit()"
                                    class="w-full rounded-lg border-stone-300 px-3 py-2.5 text-sm focus:border-rose-500 focus:ring-rose-500">
                                <option value="latest" @selected(request('sort', 'latest') === 'latest')>Terbaru</option>
                                <option value="popular" @selected(request('sort') === 'popular')>Terpopuler</option>
                                <option value="price_low" @selected(request('sort') === 'price_low')>Harga rendah</option>
                                <option value="price_high" @selected(request('sort') === 'price_high')>Harga tinggi</option>
                            </select>
                        </form>
                    </div>
                </div>

                <div id="productsContainer">
                    @include('components.product-grid', ['products' => $products])
                </div>
            </main>
        </div>
    </div>
</x-app-layout>
