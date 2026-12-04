<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ContentController;

// Home & main pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/elyucateco', [HomeController::class, 'index'])->name('elyucateco');

Route::get('/store', [ProductController::class, 'index'])->name('store');

Route::view('/about', 'about')->name('about');
Route::view('/recipe', 'recipe')->name('recipe');
Route::view('/contact', 'contact')->name('contact');
Route::view('/pay', 'pay')->name('pay');

Route::get('/message/{id}', function ($id) {
    return "Mostrando el mensaje: ({$id})";
})->where('id', '[0-9]+');

// Auth
Route::get('/login', [HomeController::class, 'showLogin'])->name('login');
Route::post('/login', [HomeController::class, 'login'])->name('login.submit');

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.submit');

Route::post('/logout', [HomeController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Cart & checkout
Route::view('/cart', 'cart')->name('cart');
Route::view('/payment', 'payment')->name('payment');
Route::post('/cart/add/{id}', function ($id) {
    return redirect()->route('cart');
})->name('cart.add');

// Content management (Admin)
Route::get('/content', [ContentController::class, 'index'])->name('content.index');
Route::get('/content/{id}/edit', [ContentController::class, 'edit'])->name('content.edit');
Route::put('/content/{id}', [ContentController::class, 'update'])->name('content.update');
Route::put('/content', [ContentController::class, 'saveAll'])->name('content.saveAll');