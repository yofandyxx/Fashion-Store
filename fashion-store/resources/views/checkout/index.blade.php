<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Checkout</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 grid gap-6 lg:grid-cols-3">
            <form method="POST" action="{{ route('checkout.process') }}" class="lg:col-span-2 bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700">Shipping address</label>
                    <textarea name="shipping_address" class="mt-1 w-full border-gray-300 rounded-md" rows="4" required>{{ old('shipping_address', auth()->user()->address) }}</textarea>
                    @error('shipping_address')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Phone</label>
                    <input name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="mt-1 w-full border-gray-300 rounded-md" required>
                    @error('phone')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input name="email" value="{{ old('email', auth()->user()->email) }}" class="mt-1 w-full border-gray-300 rounded-md" required>
                    @error('email')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Payment method</label>
                    <input name="payment_method" value="{{ old('payment_method', 'bank_transfer') }}" class="mt-1 w-full border-gray-300 rounded-md">
                </div>
                <button class="bg-gray-900 text-white rounded-md px-4 py-2">Place order</button>
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg p-6 h-fit">
                <h3 class="font-semibold text-lg">Summary</h3>
                <div class="mt-4 space-y-2">
                    <div class="flex justify-between"><span>Subtotal</span><strong>${{ number_format($subtotal, 2) }}</strong></div>
                    <div class="flex justify-between"><span>Shipping</span><strong>${{ number_format($shipping, 2) }}</strong></div>
                    <div class="flex justify-between"><span>Tax</span><strong>${{ number_format($tax, 2) }}</strong></div>
                    <div class="flex justify-between pt-3 border-t"><span>Total</span><strong>${{ number_format($total, 2) }}</strong></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
