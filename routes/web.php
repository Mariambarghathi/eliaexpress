<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\CustomerServiceController;
use App\Http\Controllers\Customer\CustomerContactController;
use App\Http\Controllers\Customer\TrackOrderController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\HeavyOrderController;

/*
|--------------------------------------------------------------------------
| Public Customer Routes
|--------------------------------------------------------------------------
*/
Route::get('/',                  [HomeController::class,               'index'])->name('customer.home');
Route::get('/services',          [CustomerServiceController::class,    'index'])->name('customer.services');
Route::get('/contact',           [CustomerContactController::class,    'index'])->name('customer.contact');
Route::get('/track-order',       [TrackOrderController::class,         'index'])->name('customer.track-order');
Route::post('/track-order',      [TrackOrderController::class,         'track'])->name('customer.track-order.track');

/*
|--------------------------------------------------------------------------
| Admin Area
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {

    // a) Guest‐only login
    Route::middleware('guest')->group(function () {
        Route::get('login',  [LoginController::class, 'showLoginForm'])
            ->name('login');
        Route::post('login', [LoginController::class, 'login'])
            ->name('login.submit');
    });

    // b) Authenticated users only
    Route::middleware('auth')->group(function () {

        // Redirect /admin → /admin/orders
        Route::get('/', fn() => redirect()->route('admin.orders.index'));

        // Logout
        Route::post('logout', [LoginController::class, 'logout'])
            ->name('logout');

        // Orders CRUD
        Route::resource('orders', OrderController::class)
            ->names('admin.orders');

        // Heavy Orders CRUD
        Route::resource('heavy-orders', HeavyOrderController::class)
            ->names('admin.heavy-orders');

        // Contacts CRUD
        Route::resource('contacts', ContactController::class)
            ->except('show')
            ->names('admin.contacts');

        // Services CRUD
        Route::resource('services', ServiceController::class)
            ->except('show')
            ->names('admin.services');

        // Users CRUD
        Route::resource('users', UserController::class)
            ->except('show')
            ->names('admin.users');
    });
});

/*
|--------------------------------------------------------------------------
| Operator panel (authenticated only)
|--------------------------------------------------------------------------
*/
Route::prefix('operator')
    ->middleware('auth')
    ->group(function () {
        Route::get('/', fn() => view('operator.dashboard'))
            ->name('operator.dashboard');
        Route::get('/orders', fn() => view('operator.order.index'))
            ->name('operator.orders.index');
        Route::get('/orders/create', fn() => view('operator.order.create'))
            ->name('operator.orders.create');
        Route::get('/orders/{id}/edit', fn() => view('operator.order.edit'))
            ->name('operator.orders.edit');
    });

/*
|--------------------------------------------------------------------------
| Delivery panel (authenticated only)
|--------------------------------------------------------------------------
*/
Route::prefix('delivery')
    ->middleware('auth')
    ->group(function () {
        Route::get('/', fn() => view('delivery.dashboard'))
            ->name('delivery.dashboard');
        Route::get('/orders', fn() => view('delivery.orders.index'))
            ->name('delivery.orders.index');
        Route::get('/orders/{id}/edit', fn() => view('delivery.orders.edit'))
            ->name('delivery.orders.edit');
    });
