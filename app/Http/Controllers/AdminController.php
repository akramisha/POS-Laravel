<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Register;

class AdminController extends Controller
{
    /**
     * Show the main admin dashboard with summary metrics.
     */
    public function dashboard()
    {
        // 1. Calculate Key Metrics
        $totalSalesCount = Sale::count();
        $totalRevenue = Sale::sum('total_amount');
        $averageSaleValue = $totalSalesCount > 0 ? $totalRevenue / $totalSalesCount : 0;
        
        // 2. Data for Sales Chart (Last 7 days) - Basic implementation
        $startDate = now()->subDays(7)->startOfDay();
        $recentSales = Sale::where('created_at', '>=', $startDate)
                           ->selectRaw('DATE(created_at) as sale_date, SUM(total_amount) as daily_revenue')
                           ->groupBy('sale_date')
                           ->orderBy('sale_date')
                           ->get();

        return view('admin.dashboard', compact(
    'totalSalesCount', 
    'totalRevenue', 
    'averageSaleValue', 
    'recentSales'
));

    }

    /**
     * Show a list of all staff and cashiers.
     */
    public function users()
    {
        // Assuming 'admin', 'staff', and 'cashier' are roles.
        // Filter out the admin role for this staff list.
        $users = Register::whereIn('role', ['staff', 'cashier'])
                     ->orderBy('name')
                     ->get();

        return view('admin.users.index', compact('users'));
    }
    
    /**
     * Show a detailed history of all sales (receipts).
     */
    public function sales()
    {
        // Fetch sales with the cashier who made them
        $sales = Sale::with('cashier')
                     ->orderBy('created_at', 'desc')
                     ->paginate(20); // Paginate for performance

        return view('admin.sales.index', compact('sales'));
    }
    
    /**
     * View a single receipt for a specific sale.
     */
    public function viewReceipt(Sale $sale)
    {
        // Ensure the Sale model is loaded with the cashier relationship if not already done by Route Model Binding
        $sale->loadMissing('cashier'); 

        // Fix 1: Explicitly decode the JSON string into a PHP associative array
        $items_array = json_decode($sale->items_json, true);

        // Prepare data structure to reuse the receipt view template
        $saleDetails = [
            'items' => $items_array, 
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
}