<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of products.
     */
    public function index(Request $request)
    {
        $query = Product::query();

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        $products = $query->paginate(15);

        $categories = [
            'silase' => 'Silase',
            'konsentrat' => 'Konsentrat',
            'fermentasi' => 'Pakan Fermentasi',
            'suplemen' => 'Suplemen',
            'probiotik' => 'Probiotik',
            'molases' => 'Molases',
        ];

        return view('admin.products.index', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        $categories = [
            'silase' => 'Silase',
            'konsentrat' => 'Konsentrat',
            'fermentasi' => 'Pakan Fermentasi',
            'suplemen' => 'Suplemen',
            'probiotik' => 'Probiotik',
            'molases' => 'Molases',
        ];

        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created product.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255|unique:products,code',
            'name' => 'required|string|max:255',
            'feed_type' => 'required|string|max:255',
            'crude_protein' => 'required|string|max:255',
            'target_livestock' => 'required|string|max:255',
            'form' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'category' => 'required|in:silase,konsentrat,fermentasi,suplemen,probiotik,molases',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        Product::create($validated);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        // Eager load photos
        $product->load('photos');
        
        $categories = [
            'silase' => 'Silase',
            'konsentrat' => 'Konsentrat',
            'fermentasi' => 'Pakan Fermentasi',
            'suplemen' => 'Suplemen',
            'probiotik' => 'Probiotik',
            'molases' => 'Molases',
        ];

        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified product.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255|unique:products,code,' . $product->id,
            'name' => 'required|string|max:255',
            'feed_type' => 'required|string|max:255',
            'crude_protein' => 'required|string|max:255',
            'target_livestock' => 'required|string|max:255',
            'form' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'category' => 'required|in:silase,konsentrat,fermentasi,suplemen,probiotik,molases',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Remove the specified product.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus!');
    }
}
