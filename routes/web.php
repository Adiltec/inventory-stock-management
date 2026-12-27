<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ListController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware(['auth', 'role'])->group(function () {
    Route::get('/', DashboardController::class);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
    Route::get('/products/{product}/barcode', [ProductController::class, 'barcode']);
    Route::get('/products/{product}/label', [ProductController::class, 'label']);
    Route::post('/products/{product}/movements', [ProductController::class, 'move']);

    Route::middleware('role:admin')->group(function () {
        Route::post('/products', [ProductController::class, 'store']);
        Route::put('/products/{product}', [ProductController::class, 'update']);
        Route::delete('/products/{product}', [ProductController::class, 'destroy']);

        Route::prefix('/lists/{type}')->whereIn('type', ['categories', 'suppliers'])->group(function () {
            Route::get('/', [ListController::class, 'index']);
            Route::post('/', [ListController::class, 'store']);
            Route::put('/{id}', [ListController::class, 'update'])->whereNumber('id');
            Route::delete('/{id}', [ListController::class, 'destroy'])->whereNumber('id');
        });

        Route::get('/report', [ReportController::class, 'index']);
        Route::get('/report/{report}/{format}', [ReportController::class, 'export'])
            ->whereIn('report', ['stock', 'movements'])->whereIn('format', ['csv', 'xlsx', 'pdf']);
        Route::resource('users', UserController::class)->only(['index', 'store', 'update']);
    });
});
