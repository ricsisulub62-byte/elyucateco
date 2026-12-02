<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\TextoController;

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
Route::post('/login', [HomeController::class, 'login'])->name('login.submit');

Route::view('/carrito', 'carrito')->name('carrito');
Route::view('/pago', 'pago')->name('pago');
Route::post('/carrito/agregar/{id}', function ($id) {
    return redirect()->route('carrito');
})->name('carrito.agregar');
Route::view('/registro', 'registro')->name('registro');
Route::post('/registro', [RegistroController::class, 'store'])->name('registro.store');

Route::post('/logout', [HomeController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');



Route::get('/textos', [TextoController::class, 'index'])->name('textos.index');
Route::get('/textos/{id}/edit', [TextoController::class, 'edit'])->name('textos.edit');
Route::put('/textos/{id}', [TextoController::class, 'update'])->name('textos.update');
Route::put('/textos', [TextoController::class, 'guardarTodos'])->name('textos.guardarTodos');