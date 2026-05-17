<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $totals = $this->calculateTotals($cartItems);

        return view('checkout.index', array_merge(compact('cartItems'), $totals));
    }

    public function process(Request $request)
    {
        $validated = $request->validate([
            'shipping_address' => 'required|string|max:1000',
            'phone' => 'required|string|max:30',
            'email' => 'required|email|max:255',
            'payment_method' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:1000',
        ]);

        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        foreach ($cartItems as $item) {
            if ($item->product->stock < $item->quantity) {
                return redirect()
                    ->route('cart.index')
                    ->with('error', "{$item->product->name} does not have enough stock.");
            }
        }

        $order = DB::transaction(function () use ($cartItems, $validated) {
            $totals = $this->calculateTotals($cartItems);

            $order = Order::create([
                'order_number' => 'ORD-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4)),
                'user_id' => Auth::id(),
                'subtotal' => $totals['subtotal'],
                'shipping_cost' => $totals['shipping'],
                'tax' => $totals['tax'],
                'discount' => 0,
                'total' => $totals['total'],
                'payment_method' => $validated['payment_method'] ?? null,
                'shipping_address' => $validated['shipping_address'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($cartItems as $item) {
                $price = $item->product->final_price;

                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'product_image' => $item->product->image,
                    'price' => $price,
                    'quantity' => $item->quantity,
                    'size' => $item->size,
                    'color' => $item->color,
                    'subtotal' => $price * $item->quantity,
                ]);

                $item->product->decrement('stock', $item->quantity);
            }

            Cart::where('user_id', Auth::id())->delete();

            return $order;
        });

        return redirect()->route('orders.show', $order)->with('success', 'Order created successfully.');
    }

    private function calculateTotals($cartItems): array
    {
        $subtotal = $cartItems->sum(fn ($item) => $item->product->final_price * $item->quantity);
        $shipping = $subtotal > 100 ? 0 : 10;
        $tax = $subtotal * 0.1;
        $total = $subtotal + $shipping + $tax;

        return compact('subtotal', 'shipping', 'tax', 'total');
    }
}
