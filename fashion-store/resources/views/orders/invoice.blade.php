<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Invoice {{ $order->order_number }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 bg-white shadow-sm sm:rounded-lg p-8">
            <div class="flex justify-between border-b pb-4">
                <div>
                    <h1 class="text-2xl font-bold">Fashion Store</h1>
                    <p class="text-gray-500">Invoice {{ $order->order_number }}</p>
                </div>
                <p>{{ $order->created_at->format('d M Y') }}</p>
            </div>
            <div class="mt-6">
                @foreach($order->items as $item)
                    <div class="flex justify-between py-3 border-b">
                        <span>{{ $item->product_name }} x {{ $item->quantity }}</span>
                        <strong>${{ number_format($item->subtotal, 2) }}</strong>
                    </div>
                @endforeach
            </div>
            <div class="mt-6 text-right text-xl font-bold">Total: ${{ number_format($order->total, 2) }}</div>
        </div>
    </div>
</x-app-layout>
