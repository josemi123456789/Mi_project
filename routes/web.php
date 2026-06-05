<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RecurringOrderController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemandHistoryController;
use App\Http\Middleware\AdminMiddleware;
use App\Models\Product;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

// ==========================================================
// RUTAS PÚBLICAS
// ==========================================================
Route::get('/', function () {
    $products = Product::all();
    return view('welcome', compact('products'));
});

// Dashboard general (Redirige al controlador)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ==========================================================
// RUTAS PARA USUARIOS AUTENTICADOS (Compradores y Admins)
// ==========================================================
Route::middleware('auth')->group(function () {
    
    // Perfil de usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Rutas para compradores: Pedidos recurrentes
    Route::resource('recurring_orders', RecurringOrderController::class);
    
    // NUEVO: Rutas del ciclo de compra y "Mis Pedidos"
    Route::get('/mis-pedidos', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/comprar/{product}', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/comprar/{product}', [OrderController::class, 'store'])->name('orders.store');
    
    // ==========================================================
    // ZONA EXCLUSIVA PARA EL ADMINISTRADOR
    // ==========================================================
    Route::middleware([AdminMiddleware::class])->group(function () {
        
        // Gestión de Productos
        Route::resource('products', ProductController::class);
        
        // Gestión de Órdenes
        Route::get('admin/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
        Route::put('admin/orders/{order}', [AdminOrderController::class, 'update'])->name('admin.orders.update');
        
        // Historial de Demanda (Datos para IA)
        Route::get('admin/demand', [DemandHistoryController::class, 'index'])->name('admin.demand.index');
        Route::get('admin/demand/export', [DemandHistoryController::class, 'export'])->name('admin.demand.export');
        
    });
});

require __DIR__.'/auth.php';