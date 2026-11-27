<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/elyucateco', [HomeController::class, 'index'])->name('elyucateco');

Route::get('/tienda', [ProductController::class, 'index'])->name('tienda');

Route::view('/nosotros', 'nosotros')->name('nosotros');
Route::view('/recetas', 'recetas')->name('recetas');
Route::view('/contacto', 'contacto')->name('contacto');
Route::view('/pay', 'pay')->name('pay');

Route::get('/mensaje/{id}', function ($id) {
    return "Mostrando el mensaje: ({$id})";
})->where('id', '[0-9]+');

Route::view('/login', 'login')->name('login');
Route::view('/carrito', 'carrito')->name('carrito');
Route::view('/pago', 'pago')->name('pago');
Route::post('/carrito/agregar/{id}', function ($id) {
    // Aquí luego guardaremos el producto en la sesión o base de datos
    return redirect()->route('carrito');
})->name('carrito.agregar');
Route::view('/registro', 'registro')->name('registro');
Route::post('/registro', [RegistroController::class, 'store'])->name('registro.store');