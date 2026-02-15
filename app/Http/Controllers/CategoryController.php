<?php

namespace App\Http\Controllers; // <-- THIS IS MANDATORY

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller {

    public function index() {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function create() {
        return view('categories.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|unique:categories,name'
        ]);

        Category::create($request->all());
        // Redirecting back to products.create after successful category creation
        return redirect()->route('products.create')->with('success','Category added. Now add your product.');
    }
}
