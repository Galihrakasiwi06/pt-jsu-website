<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of products with filtering and search.
     */
    public function index(Request $request)
    {
        $query = Product::active()->with(['stockBatches', 'primaryPhoto']);

        // Category filter
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->paginate(12);

        // Get all categories for filter
        $categories = Product::getCategories();

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product)
    {
        $product->load(['stockBatches', 'photos']);
        
        // Calculate total available stock
        $totalStock = $product->stockBatches->sum('quantity');
        
        // Get related products from same category
        $relatedProducts = Product::active()
            ->with('primaryPhoto')
            ->where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'totalStock', 'relatedProducts'));
    }
}
