<?php

use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth.basic')
    ->prefix('v1')
    ->group(function () {
        Route::get('products', [ProductController::class, 'index']);
        Route::post('products', [ProductController::class, 'store']);
        Route::get('products/{product}', [ProductController::class, 'show']);
        Route::delete('products/{product}', [ProductController::class, 'destroy']);
        Route::delete('products', [ProductController::class, 'bulkDestroy']);
    });


