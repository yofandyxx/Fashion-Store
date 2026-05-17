<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Order {{ $order->order_number }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-green-50 text-green-700 p-4 rounded-md">{{ session('success') }}</div>
            @endif
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between">
                    <div>
                        <p class="font-semibold">{{ ucfirst($order->status) }}</p>
                        <p class="text-sm text-gray-500">{{ $order->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <a href="{{ route('orders.invoice', $order) }}" class="text-gray-700 underline">Invoice</a>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                @foreach($order->items as $item)
                    <div class="p-4 border-b flex justify-between gap-4">
                        <div>
                            <h3 class="font-semibold">{{ $item->product_name }}</h3>
                            <p class="text-sm text-gray-500">Qty: {{ $item->quantity }}</p>
                        </div>
                        <strong>${{ number_format($item->subtotal, 2) }}</strong>
                    </div>
                @endforeach
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between"><span>Subtotal</span><strong>${{ number_format($order->subtotal, 2) }}</strong></div>
                <div class="flex justify-between mt-2"><span>Shipping</span><strong>${{ number_format($order->shipping_cost, 2) }}</strong></div>
                <div class="flex justify-between mt-2"><span>Tax</span><strong>${{ number_format($order->tax, 2) }}</strong></div>
                <div class="flex justify-between mt-4 text-lg"><span>Total</span><strong>${{ number_format($order->total, 2) }}</strong></div>
            </div>
        </div>
    </div>
</x-app-layout>
