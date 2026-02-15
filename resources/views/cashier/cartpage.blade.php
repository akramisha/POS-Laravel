@extends('base')

@section('content')
<div class="pos-container">

    {{-- SECTION 1: Product Selection & Search (Left Column) --}}
    <div class="product-selection-zone">
        
        <div class="pos-header">
            <h2>Product Items</h2>
        </div>

        {{-- Search Bar --}}
        <div class="mb-4">
            <input type="text" placeholder="Search products by name..."
                   class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                   onkeyup="filterProducts(this.value)" id="productSearchInput">
        </div>
        
        {{-- Category Tabs --}}
        <div class="category-tabs-container mb-4">
            {{-- All Products Tab (Default) --}}
            <button class="category-tab active-tab" data-category="all" onclick="filterByCategory('all', this)">
                All Products
            </button>
            
            {{-- Dynamic Category Tabs --}}
            @if(isset($categories))
                @foreach($categories as $category)
                    <button class="category-tab" 
                            data-category="{{ $category->id }}" 
                            onclick="filterByCategory('{{ $category->id }}', this)">
                        {{ $category->name }}
                    </button>
                @endforeach
            @endif
        </div>

        @if(session('success'))
            <div class="pos-alert success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="pos-alert error">{{ session('error') }}</div>
        @endif

        {{-- Product Grid --}}
        <div class="custom-grid" id="product-grid">
            @forelse($products as $product)
                {{-- NOTE: Added data-category-id attribute to link product to category tab --}}
                <div class="custom-card product-card" 
                     data-name="{{ strtolower($product->name) }}"
                     data-category-id="{{ $product->category->id ?? 'uncategorized' }}">
                    
                    <h3 class="custom-card-title">{{ $product->name }}</h3>
                    <p class="custom-card-price">${{ number_format($product->price, 2) }}</p>
                    <span class="custom-card-category">{{ $product->category->name ?? 'Uncategorized' }}</span>
                    <p class="custom-card-stock">Stock: {{ $product->stock_quantity }}</p>
                    
                    {{-- ADD BUTTON: SUBMITS TO SERVER --}}
                    <div class="mt-3">
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="custom-add-to-cart-btn">
                                + ADD
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-500 no-products">No products available for sale.</p>
            @endforelse
        </div>
    </div>

    {{-- SECTION 2: Cart Zone & Summary (Right Column) --}}
    <div class="cart-summary-zone">
        
        <h2 class="text-2xl font-bold mb-4">Current Sale</h2>
        
        {{-- Cart Items List --}}
        <div class="cart-items-list mb-6">
            @php
                $subtotal = 0;
            @endphp
            @forelse($cart as $productId => $item)
                @php
                    $line_total = $item['price'] * $item['quantity'];
                    $subtotal += $line_total;
                @endphp
                <div class="cart-item">
                    <span class="item-name">{{ $item['name'] }}</span>
                    <span class="item-quantity">x{{ $item['quantity'] }}</span>
                    <span class="item-price font-semibold">${{ number_format($line_total, 2) }}</span>
                    
                    {{-- Delete Item Form --}}
                    <form action="{{ route('cart.remove') }}" method="POST" class="remove-form">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $productId }}">
                        <button type="submit" class="del-btn" title="Remove Item" onclick="return confirm('Are you sure you want to remove all units of {{ $item['name'] }} from the cart?');">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm6 0a1 1 0 10-2 0v6a1 1 0 102 0V8z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </form>
                </div>
            @empty
                <p class="text-gray-500 italic p-4 text-center">No items added yet.</p>
            @endforelse
        </div>

        {{-- SUMMARY ZONE --}}
        <div class="checkout-summary-zone">
            @php
                $tax_rate = 0.08; // 8% Tax
                $discount = 0.00; // Placeholder for discount
                $tax_amount = $subtotal * $tax_rate;
                $grand_total = $subtotal + $tax_amount - $discount;
            @endphp

            <div class="summary-line">
                <span>Subtotal:</span>
                <span>${{ number_format($subtotal, 2) }}</span>
            </div>
            <div class="summary-line">
                <span>Tax (8%):</span>
                <span>${{ number_format($tax_amount, 2) }}</span>
            </div>
            <div class="summary-line mb-3">
                <span>Discount:</span>
                <span>-${{ number_format($discount, 2) }}</span>
            </div>
            
            <div class="summary-line grand-total-line">
                <span class="font-extrabold text-xl">TOTAL:</span>
                <span class="font-extrabold text-2xl">${{ number_format($grand_total, 2) }}</span>
            </div>
        </div>

        {{-- ACTION BUTTONS --}}
        <div class="action-buttons-group mt-6">
            {{-- Finalize Sale Button (NOW A FORM) --}}
            <form action="{{ route('cart.finalize') }}" method="POST" class="w-full">
                @csrf
                <button type="submit" class="finalize-btn" @if(empty($cart)) disabled @endif>
                    Finalize Sale
                </button>
            </form>
            
            {{-- Cancel Sale Button (Uses the cart.clear route) --}}
            <form action="{{ route('cart.clear') }}" method="POST" class="w-full mt-3" onsubmit="return confirm('Are you sure you want to cancel the entire sale?');">
                @csrf
                <button type="submit" class="cancel-btn">
                    Cancel Sale
                </button>
            </form>
        </div>

    </div>

</div>

    </div>

</div>

{{-- JAVASCRIPT for filtering products --}}
<script>
    const allProducts = Array.from(document.getElementsByClassName('product-card'));
    let currentFilter = 'all';
    let currentSearch = '';

    /**
     * Filters products based on the search input text.
     */
    function filterProducts(searchText) {
        currentSearch = searchText.toLowerCase();
        applyFilters();
    }

    /**
     * Filters products based on the clicked category tab.
     */
    function filterByCategory(categoryId, element) {
        currentFilter = categoryId;
        
        // 1. Update active tab styling
        const tabs = document.getElementsByClassName('category-tab');
        Array.from(tabs).forEach(tab => tab.classList.remove('active-tab'));
        element.classList.add('active-tab');
        
        // 2. Clear search input when changing category
        document.getElementById('productSearchInput').value = '';
        currentSearch = '';

        applyFilters();
    }

    /**
     * Applies both category and search filters.
     */
    function applyFilters() {
        allProducts.forEach(card => {
            const productName = card.getAttribute('data-name');
            const productCategoryId = card.getAttribute('data-category-id');
            
            // Check Category filter
            const passesCategory = currentFilter === 'all' || productCategoryId === currentFilter;
            
            // Check Search filter
            const passesSearch = productName.includes(currentSearch);
            
            // Show/Hide card based on both filters
            if (passesCategory && passesSearch) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // Initialize display on load
    document.addEventListener('DOMContentLoaded', applyFilters);
</script>

{{-- Custom Styling for POS Layout --}}
<style>
    /* New Styling for Category Tabs */
    .category-tabs-container {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #e5e7eb;
        margin-bottom: 1rem;
    }

    .category-tab {
        background-color: #f3f4f6; /* Light gray */
        color: #4b5563; /* Darker text */
        padding: 0.4rem 0.8rem;
        border-radius: 9999px; /* Pill shape */
        font-size: 0.875rem;
        font-weight: 500;
        cursor: pointer;
        border: 1px solid #e5e7eb;
        transition: all 0.2s;
        white-space: nowrap;
    }

    .category-tab:hover {
        background-color: #e5e7eb;
    }

    .category-tab.active-tab {
        background-color: #3b82f6; /* Blue 500 */
        color: white;
        border-color: #3b82f6;
    }
    
    /* Main Layout */
    .pos-container { 
        display: grid; 
        grid-template-columns: 2fr 1fr; /* 2 parts for products, 1 part for cart */
        gap: 2rem; 
        max-width: 1400px; 
        margin: 0 auto; 
        padding: 1rem; 
    }
    .product-selection-zone {
        height: calc(100vh - 40px); /* Fill screen height */
        overflow-y: auto;
        padding-right: 1rem; /* Space for scrollbar */
    }
    .cart-summary-zone {
        background: #ffffff;
        padding: 1.5rem;
        border-radius: 0.75rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        display: flex;
        flex-direction: column;
        justify-content: space-between; /* Push buttons to the bottom */
        height: calc(100vh - 40px); /* Match left height */
    }
    .pos-header h2 { font-size: 1.875rem; font-weight: 700; color: #1f2937; margin-bottom: 1rem; }
    
    /* Product Card Styling */
    .custom-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 1rem; /* adds more space between cards */
        padding: 0.5rem;
    }

    .product-card { 
        background-color: #f7f9fc; 
        border-radius: 0.5rem; 
        box-shadow: 0 2px 4px rgba(0,0,0,0.05); 
        padding: 0.8rem; 
        border: 1px solid #e5e7eb;
        transition: transform 0.2s;
    }
    .product-card:hover { border-color: #3b82f6; }
    .custom-card-title { font-size: 1rem; font-weight: 600; color: #1f2937; margin-bottom: 0.1rem;}
    .custom-card-price { font-size: 1.25rem; font-weight: 700; color: #059669; margin-bottom: 0.4rem; }
    .custom-card-category { font-size: 0.7rem; background-color: #eef2ff; color: #4338ca; padding: 0.1rem 0.5rem; border-radius: 4px; display: inline-block; }
    
    .custom-add-to-cart-btn {
        width: 100%;
        background-color: #3b82f6; /* Blue */
        color: white; 
        padding: 0.5rem; 
        border-radius: 0.375rem; 
        font-weight: 600; 
        border: none;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    .custom-add-to-cart-btn:hover { background-color: #2563eb; }

    /* Cart List Specific Styling */
    .cart-items-list {
        max-height: 40vh;
        overflow-y: auto;
        border: 1px solid #ddd;
        border-radius: 0.5rem;
        padding: 0.5rem;
    }
    .cart-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.6rem 0.5rem;
        border-bottom: 1px dashed #eee;
        font-size: 1rem;
    }
    .item-name { flex-grow: 1; margin-right: 1rem; }
    .item-quantity { color: #6b7280; font-size: 0.9rem; margin-right: 1rem; }
    .item-price { color: #1f2937; }

    /* Summary Zone */
    .summary-line {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
        border-bottom: 1px dotted #e0e0e0;
        font-size: 1.1rem;
    }
    .grand-total-line {
        padding-top: 1rem;
        border-top: 3px solid #1f2937;
        margin-top: 1rem;
        color: #b91c1c; /* Red */
    }

    /* Action Buttons */
    .action-buttons-group { margin-top: auto; } /* Pushes buttons to the bottom */

    .finalize-btn {
        width: 100%;
        background-color: #10b981; /* Green */
        color: white;
        padding: 1rem;
        border-radius: 0.5rem;
        font-weight: 700;
        border: none;
        cursor: pointer;
        font-size: 1.2rem;
    }
    .finalize-btn:disabled { background-color: #999; cursor: not-allowed; }

    .cancel-btn {
        width: 100%;
        background-color: #fca5a5; /* Light Red/Danger */
        color: #7f1d1d;
        padding: 0.75rem;
        border-radius: 0.5rem;
        font-weight: 600;
        border: 1px solid #f87171;
        cursor: pointer;
    }
    /* Styles for the delete button */
    .remove-form {
        margin-left: 1rem;
        height: 1.5rem; /* Match button size */
    }
    .del-btn {
        background-color: #ef4444; /* Red 500 */
        color: white;
        padding: 0.25rem;
        border-radius: 0.25rem;
        border: none;
        cursor: pointer;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.2s;
    }
    .del-btn:hover {
        background-color: #dc2626; /* Red 600 */
    }

    .no-products {
        color: #888;
        grid-column: 1 / -1;
        text-align: center;
    }
    .pos-alert { padding: 0.75rem; border-radius: 0.5rem; margin-bottom: 1rem; font-weight: 500; }
    .pos-alert.success { background-color: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
    .pos-alert.error { background-color: #fee2e2; color: #991b1b; border: 1px solid #f87171; }
</style>
@endsection
