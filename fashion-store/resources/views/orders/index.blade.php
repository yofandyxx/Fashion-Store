<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Orders</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 bg-white shadow-sm sm:rounded-lg">
            @forelse($orders as $order)
                <a href="{{ route('orders.show', $order) }}" class="block p-4 border-b hover:bg-gray-50">
                    <div class="flex justify-between">
                        <strong>{{ $order->order_number }}</strong>
                        <span>${{ number_format($order->total, 2) }}</span>
                    </div>
                    <p class="text-sm text-gray-500">{{ $order->items_count }} items - {{ ucfirst($order->status) }}</p>
                </a>
            @empty
                <div class="p-6 text-gray-600">No orders yet.</div>
            @endforelse
            <div class="p-4">{{ $orders->links() }}</div>
        </div>
    </div>
</x-app-layout>
