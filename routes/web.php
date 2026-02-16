<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CollectionController;
use Illuminate\Support\Facades\Auth;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/accueil', fn() => view('pages.accueil', ['accueil' => 'Welcome to the homepage']))->name('accueil');

// Login & Register
Route::get('/login', [AdminController::class, 'indexLogin'])->name('login');
Route::post('/login', [AdminController::class, 'login'])->name('login.post');

Route::get('/register', [AdminController::class, 'indexRegister'])->name('register');
Route::post('/register', [AdminController::class, 'register'])->name('pages.register');

Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

// Dashboard (admin guard)
Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard')->middleware('auth:admin');

// Admins
Route::middleware('auth:admin')->group(function () {
    Route::resource('/admins', AdminController::class);
});

// Clients
Route::middleware('auth:client')->group(function () {
    Route::get('/my-products', [ClientController::class, 'myProducts'])->name('products.my');
    Route::get('/client/home', fn() => view('pages.client.home'));
});
Route::get('/home', [ClientController::class, 'index'])->name('pages.home');

// Products
Route::get('products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create')->middleware('auth:admin');
Route::post('/products', [ProductController::class, 'store'])->name('products.store')->middleware('auth:admin');
Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit')->middleware('auth:admin');
Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update')->middleware('auth:admin');
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy')->middleware('auth:admin');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.details');

// Filtered product lists
Route::get('/men/products', [ProductController::class, 'menProducts'])->name('men.products');
Route::get('/women/products', [ProductController::class, 'womenProducts'])->name('women.products');
Route::get('/kids/products', [ProductController::class, 'kidsProducts'])->name('kids.products');
Route::get('/electronics/products', [ProductController::class, 'electronics'])->name('electronics.products');
Route::get('/cars-moto/products', [ProductController::class, 'carsAndMoto'])->name('cars-moto.products');

// Cart
Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [CartController::class, 'viewCart'])->name('cart.view');
Route::delete('/cart/remove/{index}', [CartController::class, 'removeFromCart'])->name('cart.remove');


// Static & Misc
Route::get('/shop', fn() => view('shop'))->name('shop');
Route::get('/forgot-password', fn() => view('auth.forgot-password'))->name('password.request');
Route::get('/search', [ProductController::class, 'search'])->name('search');

// Fallback
Route::fallback(fn() => response()->view('errors.404', [], 404));
// Admin Dashboard Route
Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard')->middleware('auth:admin');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('pages.products.details');

// Admin Login
Route::get('/login', [AdminController::class, 'indexLogin'])->name('login');
Route::post('/login', [AdminController::class, 'login'])->name('login.post');
Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

// Admin Registration
Route::get('/register', [AdminController::class, 'indexRegister'])->name('register');
Route::post('/register', [AdminController::class, 'register'])->name('pages.register');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('pages.products.details');
Route::get('/women', [ProductController::class, 'womenProducts'])->name('pages.products.women');
Route::get('/kids', [ProductController::class, 'kidsProducts'])->name('pages.products.kids');
Route::get('/electronics', [ProductController::class, 'electronics'])->name('electronics');
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('pages.products.details');
