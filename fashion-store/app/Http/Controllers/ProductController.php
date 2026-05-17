<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('is_active', true)->with('category');
        
        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }
        
        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }
        
        // Price range filter
        if ($request->filled('min_price')) {
            $query->whereRaw('COALESCE(sale_price, price) >= ?', [$request->min_price]);
        }
        if ($request->filled('max_price')) {
            $query->whereRaw('COALESCE(sale_price, price) <= ?', [$request->max_price]);
        }
        
        // Sort
        $sort = $request->get('sort', 'latest');
        switch($sort) {
            case 'price_low':
                $query->orderByRaw('COALESCE(sale_price, price) ASC');
                break;
            case 'price_high':
                $query->orderByRaw('COALESCE(sale_price, price) DESC');
                break;
            case 'popular':
                $query->orderBy('views', 'desc');
                break;
            default:
                $query->latest();
        }
        
        $products = $query->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)->get();
        
        if ($request->ajax()) {
            return view('components.product-grid', compact('products'))->render();
        }
        
        return view('products.index', compact('products', 'categories'));
    }

    public function filter(Request $request)
    {
        return $this->index($request);
    }

    public function quickView(Product $product)
    {
        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'description' => $product->short_description ?? $product->description,
            'price' => $product->final_price,
            'image' => $product->image,
            'url' => route('products.show', $product->slug),
        ]);
    }
    
    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
            
        // Increment views
        $product->increment('views');
        
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->limit(4)
            ->get();
            
        $recentlyViewed = session()->get('recently_viewed', []);
        array_unshift($recentlyViewed, $product->id);
        $recentlyViewed = array_unique($recentlyViewed);
        session()->put('recently_viewed', array_slice($recentlyViewed, 0, 5));
        
        return view('products.show', compact('product', 'relatedProducts'));
    }
}
