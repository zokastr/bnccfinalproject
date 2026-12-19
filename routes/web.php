<?php

use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - PT ChipiChapa
|--------------------------------------------------------------------------
*/

// Beranda: arahkan sesuai status login dan role
Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->isAdmin()
        ? redirect()->route('admin.items.index')
        : redirect()->route('catalog');
})->name('home');

// Tamu: login & register (register hanya untuk user biasa)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

// Sudah login (admin & user)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Katalog barang
    Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');

    // Keranjang / draft faktur
    // (cart.update harus didefinisikan sebelum cart.add supaya "/cart/update" tidak dianggap {item})
    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/{item}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/{itemId}', [CartController::class, 'remove'])->name('cart.remove');

    // Faktur
    Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/create', [InvoiceController::class, 'create'])->name('invoices.create');
    Route::post('/invoices', [InvoiceController::class, 'store'])->name('invoices.store');
    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
});

// Khusus admin: CRUD barang. User biasa di-redirect ke katalog oleh middleware "admin".
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('items', ItemController::class)->except(['show']);
});
