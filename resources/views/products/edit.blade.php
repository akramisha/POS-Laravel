@extends('base')

@section('content')
<div class="container mx-auto p-4 max-w-2xl">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">✏️ Edit Product: {{ $product->name }}</h2>
    
    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white p-8 rounded-xl shadow-lg">
        
        {{-- IMPORTANT: Use the 'products.update' route and the PUT method --}}
        <form action="{{ route('products.update', $product) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Product Name (Pre-filled) --}}
            <div class="mb-4">
                <label for="name" class="block text-gray-700 font-medium mb-2">Product Name <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" 
                       value="{{ old('name', $product->name) }}" required 
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="grid grid-cols-2 gap-4">
                {{-- Price (Sale Price) (Pre-filled) --}}
                <div class="mb-4">
                    <label for="price" class="block text-gray-700 font-medium mb-2">Sale Price ($)</label>
                    <input type="number" step="0.01" min="0.01" id="price" name="price" 
                           value="{{ old('price', $product->price) }}" required 
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                {{-- Stock Quantity (Pre-filled) --}}
                <div class="mb-4">
                    <label for="stock_quantity" class="block text-gray-700 font-medium mb-2">Stock Quantity <span class="text-red-500">*</span></label>
                    <input type="number" min="0" id="stock_quantity" name="stock_quantity" 
                           value="{{ old('stock_quantity', $product->stock_quantity) }}" required 
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                {{-- Size (Optional) (Pre-filled) --}}
                <div class="mb-4">
                    <label for="size" class="block text-gray-700 font-medium mb-2">Size (e.g., Small, 500ml)</label>
                    <input type="text" id="size" name="size" 
                           value="{{ old('size', $product->size) }}" 
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                {{-- Category Selection (Pre-selected) --}}
                <div class="mb-4">
                    <label for="category_id" class="block text-gray-700 font-medium mb-2">Category <span class="text-red-500">*</span></label>
                    <select id="category_id" name="category_id" required 
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Select Category --</option>
                        @foreach ($categories as $category)
                            {{-- Check for old input or the current product's category_id --}}
                            @php
                                $selected = (old('category_id') == $category->id) || ($product->category_id == $category->id);
                            @endphp
                            <option value="{{ $category->id }}" {{ $selected ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    
                    {{-- The "Add Category" Link --}}
                    <div class="text-right mt-1">
                        <a href="{{ route('categories.create') }}" target="_blank" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                            + Add New Category
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex space-x-4">
                <button type="submit" class="flex-1 bg-green-500 hover:bg-green-600 text-white font-semibold py-3 rounded-lg shadow-md transition duration-200">
                    Update Product
                </button>
                <a href="{{ route('products.index') }}" class="flex-1 text-center bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-3 rounded-lg shadow-md transition duration-200">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection