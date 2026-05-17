<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function index()
    {
        if (! Schema::hasTable('products') || ! Schema::hasTable('categories')) {
            return view('home', [
                'featuredProducts' => collect(),
                'newArrivals' => collect(),
                'categories' => collect(),
                'saleProducts' => collect(),
            ]);
        }

        $featuredProducts = Product::where('is_featured', true)
            ->where('is_active', true)
            ->limit(8)
            ->get();
            
        $newArrivals = Product::where('is_active', true)
            ->latest()
            ->limit(8)
            ->get();
            
        $categories = Category::where('is_active', true)
            ->withCount('products')
            ->get();
            
        $saleProducts = Product::whereNotNull('sale_price')
            ->where('is_active', true)
            ->limit(4)
            ->get();
            
        return view('home', compact('featuredProducts', 'newArrivals', 'categories', 'saleProducts'));
    }
}
