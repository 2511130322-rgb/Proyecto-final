<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KitchenController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\TableController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\PublicSiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicSiteController::class, 'home'])->name('home');
Route::get('/nosotros', [PublicSiteController::class, 'about'])->name('about');
Route::get('/menu', [PublicSiteController::class, 'menu'])->name('menu');
Route::get('/contacto', [PublicSiteController::class, 'contact'])->name('contact');
Route::post('/contacto', [ContactMessageController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::post('/reservaciones', [ReservationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('reservations.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('login.store');

    Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])
        ->middleware('throttle:10,1')
        ->name('auth.google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
        ->middleware('throttle:10,1')
        ->name('auth.google.callback');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'active'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])
            ->middleware('role:administrador,cajero,mesero,cocinero')
            ->name('dashboard');

        Route::middleware('role:administrador')->group(function () {
            Route::resource('usuarios', UserController::class)->names('users')->parameters(['usuarios' => 'user'])->except(['show']);
            Route::resource('categorias', CategoryController::class)->names('categories')->parameters(['categorias' => 'category'])->except(['show']);
        });

        Route::middleware('role:administrador,cajero')->group(function () {
            Route::get('productos', [ProductController::class, 'index'])->name('products.index');
        });
        Route::middleware('role:administrador')->group(function () {
            Route::get('productos/crear', [ProductController::class, 'create'])->name('products.create');
            Route::post('productos', [ProductController::class, 'store'])->name('products.store');
            Route::get('productos/{product}/editar', [ProductController::class, 'edit'])->name('products.edit');
            Route::put('productos/{product}', [ProductController::class, 'update'])->name('products.update');
            Route::delete('productos/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
        });

        Route::middleware('role:administrador,mesero')->group(function () {
            Route::resource('mesas', TableController::class)->names('tables')->parameters(['mesas' => 'table'])->except(['show']);
        });

        Route::middleware('role:administrador,mesero,cajero')->group(function () {
            Route::resource('clientes', CustomerController::class)->names('customers')->parameters(['clientes' => 'customer'])->except(['show']);
        });

        Route::middleware('role:administrador,mesero')->group(function () {
            Route::get('reservaciones', [AdminReservationController::class, 'index'])->name('reservations.index');
            Route::get('reservaciones/{reservation}', [AdminReservationController::class, 'show'])->name('reservations.show');
            Route::patch('reservaciones/{reservation}', [AdminReservationController::class, 'update'])->name('reservations.update');
        });

        // Pedidos (Etapa 8)
        Route::middleware('role:administrador,mesero,cajero')->group(function () {
            Route::get('pedidos', [OrderController::class, 'index'])->name('orders.index');
        });
        Route::middleware('role:administrador,mesero')->group(function () {
            Route::get('pedidos/crear', [OrderController::class, 'create'])->name('orders.create');
            Route::post('pedidos', [OrderController::class, 'store'])->name('orders.store');
            Route::get('pedidos/{order}/editar', [OrderController::class, 'edit'])->name('orders.edit');
            Route::put('pedidos/{order}', [OrderController::class, 'update'])->name('orders.update');
            Route::delete('pedidos/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
        });
        Route::middleware('role:administrador,mesero,cajero')->group(function () {
            Route::get('pedidos/{order}', [OrderController::class, 'show'])->name('orders.show');
        });
        Route::middleware('role:administrador,mesero,cocinero')->group(function () {
            Route::patch('pedidos/{order}/estado', [OrderController::class, 'updateStatus'])->name('orders.status');
        });

        // Cocina (Etapa 8)
        Route::middleware('role:administrador,cocinero')->group(function () {
            Route::get('cocina', [KitchenController::class, 'index'])->name('kitchen.index');
        });

        // Ventas / pagos (Etapa 9)
        Route::middleware('role:administrador,cajero')->group(function () {
            Route::get('ventas', [SaleController::class, 'index'])->name('sales.index');
            Route::get('ventas/crear', [SaleController::class, 'create'])->name('sales.create');
            Route::post('ventas', [SaleController::class, 'store'])->name('sales.store');
            Route::get('ventas/{sale}', [SaleController::class, 'show'])->name('sales.show');
            Route::patch('ventas/{sale}/anular', [SaleController::class, 'void'])->name('sales.void');
        });

        Route::get('reportes', [ReportController::class, 'index'])
            ->middleware('role:administrador')
            ->name('reports.index');
    });
