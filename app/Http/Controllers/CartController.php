<?php

namespace App\Http\Controllers;
use App\Models\Sale;
use App\Models\Product;
use App\Models\Category; // <-- MUST BE IMPORTED
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display the POS/Cart page.
     * Fetches all products, all categories, and the current cart contents from the session.
     */
    public function index()
    {
        $products = Product::with('category')->get();
        $categories = Category::all(); 
        $cart = session()->get('cart', []); 
        
        return view('cashier.cartpage', compact('products', 'categories', 'cart'));
    }


    /**
     * Add a product to the cart (stored in the session).
     */
    public function addProductToCart(Request $request)
    {
        $productId = $request->input('product_id');
        $product = Product::find($productId);

        if (!$product) {
            return redirect()->back()->with('error', 'Product not found.');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity']++;
        } else {
            $cart[$productId] = [
                "id" => $product->id,
                "name" => $product->name,
                "price" => $product->price,
                "quantity" => 1
            ];
        }

        session()->put('cart', $cart);
        return redirect()->route('cashier.pos')->with('success', $product->name . ' added to cart.');
    }

    /**
     * Remove a product completely from the cart (session).
     */
    public function removeProductFromCart(Request $request) 
    {
        $productId = $request->input('product_id');
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
            return redirect()->route('cashier.pos')->with('success', 'Item removed from cart.');
        }

        return redirect()->route('cashier.pos')->with('error', 'Item not found in cart.');
    }
    
    /**
     * Clear the cart (e.g., after checkout or cancelling).
     */
    public function clearCart()
    {
        session()->forget('cart');
        return redirect()->route('cashier.pos')->with('success', 'Cart cleared successfully.');
    }

    public function finalizeSale()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cashier.pos')->with('error', 'The cart is empty. Cannot finalize sale.');
        }

        // --- 1. Calculate Totals ---
        $subtotal = 0;
        $tax_rate = 0.08; 
        $discount = 0.00;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $tax_amount = $subtotal * $tax_rate;
        $grand_total = $subtotal + $tax_amount - $discount;

        // --- 2. Save the Sale Record to Database (USING SESSION ID) ---
        $transaction_id = 'TRX-' . time();
        $cashierId = session('user_id'); // <-- Using your custom session key
        
        Sale::create([
            'transaction_id' => $transaction_id,
            'user_id' => $cashierId, // Link to the user who made the sale
            'total_amount' => $grand_total,
            'subtotal' => $subtotal,
            'tax_amount' => $tax_amount,
            'discount' => $discount,
            'items_json' => json_encode($cart),
        ]);

        // --- 3. Prepare Data for Receipt ---
        $saleDetails = [
            'items' => $cart,
            'subtotal' => $subtotal,
            'tax_amount' => $tax_amount,
            'grand_total' => $grand_total,
            'date' => now()->format('M d, Y H:i:s'),
            'transaction_id' => $transaction_id,
        ];

        // --- 4. Clear the Cart ---
        session()->forget('cart');

        // --- 5. Return the Receipt View ---
        return view('cashier.receipt', compact('saleDetails'));
    }
}