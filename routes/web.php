<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArmadorController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\TiendaController;
use App\Http\Controllers\AdminProductoController;

// --- RUTAS DE LA TIENDA ---
Route::get('/', [TiendaController::class, 'index'])->name('inicio');
Route::get('/catalogo/{uso?}', [TiendaController::class, 'catalogo'])->name('catalogo');
Route::get('/producto/{id}', [TiendaController::class, 'show'])->name('producto.show');

// --- RUTAS DEL ADMIN ---
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/productos', [AdminProductoController::class, 'index'])->name('admin.productos');
    Route::get('/admin/productos/crear', [AdminProductoController::class, 'create'])->name('admin.productos.create');
    Route::post('/admin/productos', [AdminProductoController::class, 'store'])->name('admin.productos.store');
    Route::delete('/admin/productos/{id}', [AdminProductoController::class, 'destroy'])->name('admin.productos.destroy');
    Route::get('/admin/productos/{id}/editar', [AdminProductoController::class, 'edit'])->name('admin.productos.edit');
    Route::put('/admin/productos/{id}', [AdminProductoController::class, 'update'])->name('admin.productos.update');
});

// --- AUTENTICACIÓN ---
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
| PERSONA 3 (rama armador): armador, pedidos y administración de pedidos
|--------------------------------------------------------------------------
| Solo la persona 3 toca este bloque.
*/
Route::get('/armador', [ArmadorController::class, 'index'])
    ->middleware('auth')
    ->name('armador.index');