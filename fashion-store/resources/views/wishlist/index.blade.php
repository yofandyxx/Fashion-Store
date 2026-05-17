<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Wishlist</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($wishlistItems as $item)
                <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                    <a href="{{ route('products.show', $item->product->slug) }}">
                        <img src="{{ $item->product->image ?? 'https://via.placeholder.com/400x500' }}" alt="{{ $item->product->name }}" class="w-full h-64 object-cover">
                    </a>
                    <div class="p-4">
                        <h3 class="font-semibold">{{ $item->product->name }}</h3>
                        <p class="text-pink-600 font-bold">${{ number_format($item->product->final_price, 2) }}</p>
                        <form method="POST" action="{{ route('wishlist.remove', $item->product) }}" class="mt-3">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 underline">Remove</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white p-6 shadow-sm sm:rounded-lg text-gray-600">Your wishlist is empty.</div>
            @endforelse
        </div>
    </div>
</x-app-layout>
