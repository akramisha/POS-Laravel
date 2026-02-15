<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category; // You'll need this to show categories in the 'create' and 'edit' forms
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Eager load the category relationship for efficiency
        $products = Product::with('category')->get(); 
        return view('products.index', ['products' => $products]);
    }

    // --- The create method (already good, but fetch categories) ---
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        // Pass categories to the view so the user can select one
        return view('products.create', compact('categories'));
    }

    // --- The store method: Handles data submission ---
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validation: Essential for data integrity
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:products,name',
            'price' => 'required|numeric|min:0.01',
            'size' => 'nullable|string|max:50',
            'category_id' => 'required|exists:categories,id',
            // You might want an 'sku' or 'barcode' field too
        ]);

        // 2. Create the Product
        Product::create($validatedData);

        // 3. Redirect with a success message
        return redirect()->route('products.index')->with('success', 'Product created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        // This is usually for a detailed view, but often not used in admin panels.
        // If needed, simply return the product view:
        return view('products.show', compact('product'));
    }

    // --- The edit method: Prepares the form for updating ---
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        // Pass the product data and categories to the view
        return view('products.edit', compact('product', 'categories'));
    }

    // --- The update method: Handles data update submission ---
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        // 1. Validation: Use Rule::unique to ignore the current product's name
        $validatedData = $request->validate([
            'name' => [
                'required', 
                'string', 
                'max:255', 
                Rule::unique('products')->ignore($product->id),
            ],
            'price' => 'required|numeric|min:0.01',
            'size' => 'nullable|string|max:50',
            'category_id' => 'required|exists:categories,id',
        ]);

        // 2. Update the Product
        $product->update($validatedData);

        // 3. Redirect with a success message
        return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }

    // --- The destroy method: Deletes the product ---
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
    }
}