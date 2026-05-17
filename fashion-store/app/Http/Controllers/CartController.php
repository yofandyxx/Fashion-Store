<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->where('is_saved_for_later', false)
            ->get();
            
        $savedItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->where('is_saved_for_later', true)
            ->get();
            
        $recommendations = Product::where('is_active', true)
            ->inRandomOrder()
            ->limit(8)
            ->get();
            
        $subtotal = $cartItems->sum(function($item) {
            return $item->product->final_price * $item->quantity;
        });
        
        // Hitung shipping
        $shipping = $subtotal > 500000 ? 0 : 20000;
        $tax = $subtotal * 0.11;
        $total = $subtotal + $shipping + $tax;
        
        return view('cart.index', compact('cartItems', 'savedItems', 'recommendations', 'subtotal', 'shipping', 'tax', 'total'));
    }
    
    public function saveForLater($id)
    {
        $cartItem = Cart::where('user_id', Auth::id())->findOrFail($id);
        $cartItem->update(['is_saved_for_later' => true]);
        
        return redirect()->route('cart.index')->with('success', 'Item moved to saved items');
    }
    
    public function moveToCart($id)
    {
        $cartItem = Cart::where('user_id', Auth::id())->findOrFail($id);
        $cartItem->update(['is_saved_for_later' => false]);
        
        return redirect()->route('cart.index')->with('success', 'Item moved to cart');
    }
    
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:100',
            'size' => 'nullable|string',
            'color' => 'nullable|string'
        ]);
        
        $product = Product::findOrFail($request->product_id);

        $cart = Cart::firstOrNew([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'size' => $request->size,
            'color' => $request->color,
            'is_saved_for_later' => false
        ]);

        $newQuantity = ($cart->quantity ?? 0) + (int) $request->quantity;

        if ($product->stock < $newQuantity) {
            $message = 'Stock tidak mencukupi!';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message
                ], 422);
            }

            return back()->with('error', $message);
        }

        $cart->quantity = $newQuantity;
        $cart->save();
        
        $cartCount = Cart::where('user_id', Auth::id())->where('is_saved_for_later', false)->sum('quantity');
        
        if (! $request->expectsJson()) {
            return back()->with('success', 'Produk ditambahkan ke keranjang!');
        }

        return response()->json([
            'success' => true,
            'message' => 'Produk ditambahkan ke keranjang!',
            'cart_count' => $cartCount,
            'cart_total' => number_format($this->getCartTotal(), 0, ',', '.')
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        $cartItem = Cart::with('product')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        if ($cartItem->product->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Stock tidak mencukupi!'
            ], 422);
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return response()->json([
            'success' => true,
            'cart_total' => number_format($this->getCartTotal(), 0, ',', '.')
        ]);
    }

    public function updateQuantity(Request $request)
    {
        return $this->update($request, $request->input('id'));
    }

    public function remove($id)
    {
        Cart::where('user_id', Auth::id())->findOrFail($id)->delete();

        return redirect()->route('cart.index')->with('success', 'Item removed from cart');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['coupon' => 'required|string']);

        return back()->with('error', 'Coupon feature is not active yet.');
    }
    
    private function getCartTotal()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->where('is_saved_for_later', false)
            ->get();
            
        return $cartItems->sum(function($item) {
            return $item->product->final_price * $item->quantity;
        });
    }
}
