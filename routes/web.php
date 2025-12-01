<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductoController; // <-- Importamos el controlador de productos
use App\Http\Controllers\ClienteController; // <-- Importamos el controlador de clientes
use App\Http\Controllers\ProveedorController; // <-- Importar el controlador de proveedores
use App\Http\Controllers\InventarioController; //<-- Importar el controlador de inventario
use App\Http\Controllers\CompraController; // <-- Importamos el controlador de compras
use App\Http\Controllers\VentaController; // <-- Importar el controlador de ventas
use App\Http\Controllers\ReporteController; // <-- Importar el controlador de reportes

// Rutas de autenticación
Route::get('/', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Rutas de productos
Route::prefix('productos')->name('productos.')->group(function () {
    Route::get('/', [ProductoController::class, 'index'])->name('index');
    Route::get('/create', [ProductoController::class, 'create'])->name('create');
    Route::post('/store', [ProductoController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [ProductoController::class, 'edit'])->name('edit');
    Route::put('/{id}', [ProductoController::class, 'update'])->name('update');

    // Ruta para anular producto (modifica el estado)
    Route::post('/{id}/anular', [ProductoController::class, 'anular'])->name('anular');

    // Manejo de las notificaciones de stock
    Route::get('/productos/stock-bajo-ajax', [ProductoController::class, 'stockBajoAjax'])->name('productos.stockBajoAjax');
});

// Rutas de clientes
Route::prefix('clientes')->name('clientes.')->group(function () {
    Route::get('/', [ClienteController::class, 'index'])->name('index');
    Route::get('/create', [ClienteController::class, 'create'])->name('create');
    Route::post('/store', [ClienteController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [ClienteController::class, 'edit'])->name('edit');
    Route::put('/{id}', [ClienteController::class, 'update'])->name('update');

    Route::post('/{id}/anular', [ClienteController::class, 'anular'])->name('anular');
});

// Rutas de proveedores
Route::prefix('proveedores')->name('proveedores.')->group(function () {
    Route::get('/', [ProveedorController::class, 'index'])->name('index');
    Route::get('/create', [ProveedorController::class, 'create'])->name('create');
    Route::post('/store', [ProveedorController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [ProveedorController::class, 'edit'])->name('edit');
    Route::put('/{id}', [ProveedorController::class, 'update'])->name('update');
    Route::post('/{id}/anular', [ProveedorController::class, 'anular'])->name('anular');
});

// Rutas de inventario
Route::prefix('inventario')->name('inventario.')->group(function () {
    Route::get('/', [InventarioController::class, 'index'])->name('index');
    Route::post('/{id}/reabastecer', [InventarioController::class, 'reabastecer'])->name('reabastecer');
});

// Rutas de compras
Route::prefix('compras')->name('compras.')->group(function () {
    Route::get('/', [CompraController::class, 'index'])->name('index');
    Route::get('/create', [CompraController::class, 'create'])->name('create');
    Route::post('/store', [CompraController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [CompraController::class, 'edit'])->name('edit');
    Route::put('/{id}', [CompraController::class, 'update'])->name('update');
    Route::post('/{id}/anular', [CompraController::class, 'anular'])->name('anular');
    Route::get('/{id}/detalle', [CompraController::class, 'detalle'])->name('detalle');
});

// Rutas de ventas
Route::prefix('ventas')->name('ventas.')->group(function () {
    Route::get('/', [VentaController::class, 'index'])->name('index');
    Route::get('/create', [VentaController::class, 'create'])->name('create');
    Route::post('/store', [VentaController::class, 'store'])->name('store');
    Route::get('/{id}/detalle', [VentaController::class, 'detalle'])->name('detalle');
    Route::post('/{id}/anular', [VentaController::class, 'anular'])->name('anular');
});

// Rutas de reportes
Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
