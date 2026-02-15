@extends('base')

@section('content')
<div class="container mx-auto p-4 max-w-2xl">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Add New Product</h2>
    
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
        <div class="card shadow">
            <div class="card-body">
 <form action="{{ route('products.store') }}" method="POST">
            @csrf

            {{-- Product Name --}}
            

            <div class="form-group">
    <label >Product Name <span class="text-red-500">*</span></label>
    <input type="text" id="name" name="name" value="{{ old('name') }} " class="form-control"  >
  </div>
<br>
            <div class="form-group">
                {{-- Price (Sale Price) --}}
                    <label >Sale Price ($)</label>
                    <input type="number" step="0.01" min="0.01" id="price" name="price" value="{{ old('price') }}" required 
                     class="form-control" >
                
                {{-- Stock Quantity
                <div class="mb-4">
                    <label for="stock_quantity" class="block text-gray-700 font-medium mb-2">Stock Quantity <span class="text-red-500">*</span></label>
                    <input type="number" min="0" id="stock_quantity" name="stock_quantity" value="{{ old('stock_quantity', 0) }}" required 
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div> --}}
            </div>
<br>
            <div class="form-group">
                {{-- Size (Optional) --}}
                <div class="mb-4">
                    <label >Size (e.g., Small, 500ml)</label>
                    <input type="text" id="size" name="size" value="{{ old('size') }}" 
                            class="form-control" >
                </div>
                </div>
                {{-- Category Selection --}}
                <div class="form-group">
                    <label >Category <span class="text-red-500">*</span></label>
                    <select  name="category_id" required 
                            class="form-control">
                        <option value="">-- Select Category --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    
                    <br>
                    {{-- The "Add Category" Link --}}
                    <div class="text-right mt-1">
                        <a href="{{ route('categories.create') }}"  class="">
                            Add New Category
                        </a>
                    </div>
                </div>
            
<br>
            <div class="mt-6">
                <button type="submit" class="order-btn">
                    Save Product
                </button>
            </div>
        </form>
            </div>
        </div>
    
       
    </div>
</div>
@endsection