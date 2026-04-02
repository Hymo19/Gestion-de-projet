<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\InvoiceController;


Route::get('/', function () {
    return redirect()->route('login');
});

// ── Routes publiques ──────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login']);
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── Routes protégées ──────────────────────────────────
Route::middleware('auth.custom')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Catégories (admin seulement)
    Route::middleware('admin')->group(function () {
        Route::resource('categories', CategoryController::class);
    });

    // Produits
    Route::resource('products', ProductController::class);

    // Clients
    Route::resource('clients', ClientController::class);

    // Panier
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/',                [CartController::class, 'index'])->name('index');
        Route::post('/add',            [CartController::class, 'add'])->name('add');
        Route::patch('/{cartItem}',    [CartController::class, 'update'])->name('update');
        Route::delete('/{cartItem}',   [CartController::class, 'remove'])->name('remove');
        Route::delete('/',             [CartController::class, 'clear'])->name('clear');
    });

    // Factures
    Route::prefix('invoices')->name('invoices.')->group(function () {
        Route::get('/',                        [InvoiceController::class, 'index'])->name('index');
        Route::get('/create',                  [InvoiceController::class, 'create'])->name('create');
        Route::get('/create-from-cart',        [InvoiceController::class, 'createFromCart'])->name('create-from-cart');
        Route::post('/store-from-cart',        [InvoiceController::class, 'storeFromCart'])->name('store-from-cart');
        Route::get('/{invoice}',               [InvoiceController::class, 'show'])->name('show');
        Route::patch('/{invoice}/status',      [InvoiceController::class, 'updateStatus'])->name('update-status');
        Route::get('/{invoice}/pdf',           [InvoiceController::class, 'pdf'])->name('pdf');
        Route::delete('/{invoice}',            [InvoiceController::class, 'destroy'])->name('destroy');
    });

});