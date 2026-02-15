<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminController;
use App\Models\Product;
use App\Models\Category;

// --- Home page ---
Route::get('/', function () {
    return view('welcome');
});

// --- Authentication (Register/Login/Logout) ---
Route::get('/hello', [UserController::class, 'showRegisterForm']);
Route::post('/hello', [UserController::class, 'register']);
Route::get('/helo', [UserController::class, 'showLoginForm'])->name('login');
Route::post('/helo', [UserController::class, 'login']);
Route::post('/logout', [UserController::class, 'logout']);

// --- Admin Portal Pages ---
Route::get('/admin', function () {
    // Show admin login form
    return view('admin'); // this is your admin login page
})->name('admin.login');

// --- Admin login processing ---
// Route::post('/admin/login', [UserController::class, 'loginAdmin'])->name('admin.login.submit');

// --- Admin portal (protected) ---
// Admin Dashboard
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

// Admin Users page
Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users.index');

// Admin Sales History
Route::get('/admin/sales', [AdminController::class, 'sales'])->name('admin.sales.index');

// Admin single sale receipt
Route::get('/admin/sales/{sale}', [AdminController::class, 'viewReceipt'])->name('admin.sales.receipt');

// --- POS / Cashier Pages ---
Route::get('/pos', function () {
    $products = Product::with('category')->get();
    $cart = session()->get('cart', []);
    return view('cashier.cartpage', compact('products', 'cart'));
})->name('cashier.pos');

// POS cart actions via CartController
Route::controller(CartController::class)->group(function () {
    Route::get('/pos', 'index')->name('cashier.pos');
    Route::post('/cart/add', 'addProductToCart')->name('cart.add');
    Route::post('/cart/remove', 'removeProductFromCart')->name('cart.remove');
    Route::post('/cart/clear', 'clearCart')->name('cart.clear');
    Route::post('/cart/finalize', 'finalizeSale')->name('cart.finalize');
});

// --- Product & Category Management ---
Route::resource('products', ProductController::class);
Route::resource('categories', CategoryController::class)->only(['create', 'store']);


// profile
use App\Http\Controllers\ProfileController;
Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

//invoice
use App\Http\Controllers\SaleController;
Route::get('invoices', [SaleController::class, 'index'])->name('admin.invoices.index');
Route::get('invoices/{transaction_id}', [SaleController::class, 'showReceipt'])->name('admin.invoices.show');
Route::get('/cashier/sales-history', [SaleController::class, 'cashierSales'])->name('cashier.sales.index');