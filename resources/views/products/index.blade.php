@extends('base')

@section('content')
<div class="custom-container">

    <div class="custom-header">
        <h2>Product Inventory</h2>
        <a href="{{ route('products.create') }}" class="custom-add-btn">+ Add Product</a>
    </div>

    @if(session('success'))
        <div class="custom-alert">{{ session('success') }}</div>
    @endif

    <div class="custom-grid">
        @forelse($products as $product)
            <div class="custom-card">
                
                {{-- Buttons --}}
                <div class="custom-card-buttons">
                    <a href="{{ route('products.edit', $product) }}" class="custom-edit-btn">Edit</a>
                    <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="custom-delete-btn">Delete</button>
                    </form>
                </div>

                {{-- Product Info --}}
                <h3 class="custom-card-title">{{ $product->name }}</h3>
                <p class="custom-card-price">${{ number_format($product->price, 2) }}</p>
                <span class="custom-card-category">{{ $product->category->name ?? 'Uncategorized' }}</span>
                @if($product->size)
                    <p class="custom-card-size">Size: {{ $product->size }}</p>
                @endif

            </div>
        @empty
            <p>No products found. Add a new one!</p>
        @endforelse
    </div>

</div>
@endsection
