<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the products.
     * Newest products appear at the top.
     */
    public function index()
    {
        // Fetch products sorted by latest first
        $products = Product::latest()->get();
        
        return view('admin_panel.products', compact('products'));
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        // 1. Validate the input
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'price'          => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
        ]);

        /** 
         * 2. Save the product
         * We use $validated instead of $request->all() to 
         * ignore the _token and prevent MassAssignment errors.
         */
        Product::create($validated);

        // 3. Redirect with success message for SweetAlert
        return back()->with('success', 'Product added to inventory successfully!');
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'price'          => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
        ]);

        $product->update($validated);

        return back()->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Product removed from inventory.');
    }
}