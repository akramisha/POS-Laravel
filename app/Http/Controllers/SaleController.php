<?php

namespace App\Http\Controllers;
use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('cashier')->latest()->get();
        return view('admin.invoices.index', compact('sales'));
    }

    // Show a specific receipt
   public function showReceipt($transaction_id)
    {
        // Must use with('cashier') to access the cashier relationship
        $sale = Sale::with('cashier')->where('transaction_id', $transaction_id)->firstOrFail(); 

        $saleDetails = [
            'items' => json_decode($sale->items_json, true), // FIX for array error
            'subtotal' => $sale->subtotal,
            'tax_amount' => $sale->tax_amount,
            'grand_total' => $sale->total_amount,
            'date' => $sale->created_at->format('M d, Y H:i:s'),
            'transaction_id' => $sale->transaction_id,
            // 🚨 NEW LINE: Pass the cashier's name from the relationship
            'cashier_name' => $sale->cashier->name ?? 'N/A' 
        ];

        return view('cashier.receipt', compact('saleDetails'));
    }

    public function cashierSales()
{
    // Get the ID of the currently logged-in user
    $cashierId = session('user_id'); 
    
    // Fetch sales filtered by the user_id, eager load cashier details, and paginate
    $sales = Sale::with('cashier')
                   ->where('user_id', $cashierId) // <-- CRUCIAL FILTER
                   ->latest()
                   ->paginate(20); 

    // Reuse the Admin's invoice list view for consistent UI
    return view('admin.invoices.index', compact('sales')); 
}
}
