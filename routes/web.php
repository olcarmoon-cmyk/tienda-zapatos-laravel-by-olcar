<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\ClienteController;


Route::get('/', function () {
    return redirect('/dashboard');
});

Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/dashboard',
        [DashboardController::class, 'index'])
        ->name('dashboard');

    // PRODUCTOS
    Route::resource('productos', ProductoController::class)
        ->except(['show'])
        ->parameters(['productos' => 'id']);
    
    // CLIENTES
    Route::resource('clientes', ClienteController::class)
        ->except(['show'])
        ->parameters(['clientes' => 'id']);

    // VENTAS
    Route::resource('ventas', VentaController::class)
        ->only(['index', 'create', 'store', 'show'])
        ->parameters(['ventas' => 'id']);

    // PROFILE
    Route::get('/profile',
        [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile',
        [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile',
        [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
