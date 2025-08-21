<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

Route::prefix('v1')->group(function () {
    Route::apiResource('orders', OrderController::class)->only([
        'index', 'store', 'update'
    ]);

    Route::get('orders-stats', [OrderController::class, 'stats']);
});

Route::get('/health', function () {
    return response()->json([
        'status' => 'healthy',
        'timestamp' => now(),
        'service' => 'GEMGEM Order Management API',
        'version' => app()->version(),
        'php_version' => phpversion(),
        'database' => [
            'connection' => config('database.default'),
            'status' => 'connected'
        ]
    ]);
});
