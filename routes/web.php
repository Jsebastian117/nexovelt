<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArmadorController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/armador', [ArmadorController::class, 'index'])->name('armador.index');