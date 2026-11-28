<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SesionController;

Route::middleware('guest')->group(function () {
    Route::get('/registro', [SesionController::class, 'mostrarRegistro'])->name('registro');
    Route::post('/registro', [SesionController::class, 'registrar']);
    Route::get('/login', [SesionController::class, 'mostrarLogin'])->name('login');
    Route::post('/login', [SesionController::class, 'login']);
});

Route::post('/logout', [SesionController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| PERSONA 2 (rama tienda): inicio, catálogo y administración de productos
|--------------------------------------------------------------------------
| Solo la persona 2 toca este bloque.
*/
Route::get('/', function () {
    return view('welcome'); // temporal: la tienda lo reemplaza por su inicio
});


/*
|--------------------------------------------------------------------------
| PERSONA 3 (rama armador): armador, pedidos y administración de pedidos
|--------------------------------------------------------------------------
| Solo la persona 3 toca este bloque.
*/