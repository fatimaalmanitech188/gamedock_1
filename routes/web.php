<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SearchController;

// Home
Route::get('/', function () {
    $featuredProducts = \App\Models\Product::where('is_featured', true)->take(4)->get();
    return view('index', compact('featuredProducts'));
});

// Storefront Pages
Route::view('/products', 'products')->name('products.page');
Route::view('/new-releases', 'new-releases');
Route::view('/contact', 'contact');
Route::view('/cart', 'cart');
Route::view('/checkout', 'checkout');
Route::view('/product-detail', 'product-detail');
Route::view('/thank-you', 'thankyou');

// Feedback
Route::get('/customer-feedback', [FeedbackController::class, 'show']);
Route::post('/submit-feedback', [FeedbackController::class, 'submit']);
Route::get('/admin/feedback', [FeedbackController::class, 'index']);

// Admin Panel Home
Route::get('/admin', function () {
    $products = \App\Models\Product::all();
    return view('admin.index', compact('products'));
})->name('admin.home');


// Admin CRUD
Route::prefix('admin')->group(function () {
    Route::resource('products', ProductController::class);
    Route::resource('category', CategoryController::class);
});

Route::get('/search',[SearchController::class, 'search'])->name('products.search');
Route::get('/products/search',[ProductController::class, 'search'])->name('products.legacy-search');