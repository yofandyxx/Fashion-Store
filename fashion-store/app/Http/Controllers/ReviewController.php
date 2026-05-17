<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review' => ['nullable', 'string', 'max:2000'],
            'order_id' => ['nullable', 'exists:orders,id'],
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'order_id' => $validated['order_id'] ?? null,
            'rating' => $validated['rating'],
            'review' => $validated['review'] ?? null,
            'is_verified_purchase' => false,
            'is_approved' => false,
        ]);

        return back()->with('success', 'Review submitted and waiting for approval.');
    }
}
