<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $orders = Order::with('items')
            ->where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        $orderCount = Order::where('user_id', $user->id)->count();
        $cartCount = $user->carts()->sum('quantity');
        $wishlistCount = $user->wishlists()->count();
        $featuredProducts = Product::where('is_active', true)
            ->where('is_featured', true)
            ->limit(4)
            ->get();

        return view('dashboard', compact(
            'orders',
            'orderCount',
            'cartCount',
            'wishlistCount',
            'featuredProducts'
        ));
    }
}
