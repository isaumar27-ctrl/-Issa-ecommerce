<?php
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'home'])->name('home');

Route::get('/dashboard', [DashboardController::class,'index']) ->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/products',[ProductController::class, 'index']) ->name('products.index');

Route::middleware(['auth','admin'])->group(function () {

Route::get('/products/create',[ProductController::class, 'create']) ->name('products.create');

Route::post('/products',[ProductController::class, 'store']) ->name('products.store');

Route::get('/products/{id}/edit',[ProductController::class, 'edit']) ->name('products.edit');

Route::put('/products/{id}',[ProductController::class, 'update']) ->name('products.update');

Route::delete('/products/{id}',[ProductController::class, 'destroy']) ->name('products.destroy');


Route::get('/orders',[OrderController::class, 'index']) ->name('orders.index');

Route::put('/orders/{id}',[OrderController::class, 'update']) ->name('orders.update');

Route::delete('/orders/{id}',[OrderController::class, 'destroy']) ->name('orders.destroy');
});

Route::get('/products/{id}',[ProductController::class, 'show']) ->name('products.show');

Route::middleware(['auth'])->group(function () {

Route::get('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

Route::get('/orders/{id}',[OrderController::class, 'show']) ->name('orders.show');

});

Route::get('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');











Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
