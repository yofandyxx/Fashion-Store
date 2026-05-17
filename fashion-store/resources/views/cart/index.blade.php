<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Cart</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('error'))
                <div class="mb-4 bg-red-50 text-red-700 p-4 rounded-md">{{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div class="mb-4 bg-green-50 text-green-700 p-4 rounded-md">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                @forelse($cartItems as $item)
                    <div class="p-4 border-b flex gap-4 items-center">
                        <img src="{{ $item->product->image ?? 'https://via.placeholder.com/120' }}" alt="{{ $item->product->name }}" class="w-20 h-20 object-cover rounded-md">
                        <div class="flex-1">
                            <h3 class="font-semibold">{{ $item->product->name }}</h3>
                            <p class="text-sm text-gray-500">Qty: {{ $item->quantity }}</p>
                            <p class="text-pink-600 font-bold">${{ number_format($item->subtotal, 2) }}</p>
                        </div>
                        <form method="POST" action="{{ route('cart.remove', $item) }}">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 underline">Remove</button>
                        </form>
                    </div>
                @empty
                    <div class="p-6 text-gray-600">Your cart is empty.</div>
                @endforelse
            </div>

            @if($cartItems->isNotEmpty())
                <div class="mt-6 bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between"><span>Subtotal</span><strong>${{ number_format($subtotal, 2) }}</strong></div>
                    <div class="flex justify-between mt-2"><span>Shipping</span><strong>${{ number_format($shipping, 2) }}</strong></div>
                    <div class="flex justify-between mt-2"><span>Tax</span><strong>${{ number_format($tax, 2) }}</strong></div>
                    <div class="flex justify-between mt-4 text-lg"><span>Total</span><strong>${{ number_format($total, 2) }}</strong></div>
                    <a href="{{ route('checkout') }}" class="mt-6 inline-block bg-gray-900 text-white rounded-md px-4 py-2">Checkout</a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
