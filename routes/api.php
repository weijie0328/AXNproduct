<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;

Route::post('/login', [AuthController::class, 'login']);

Route::post('/test-login', function () {
    return response()->json(['ok' => true]);
});

Route::middleware('auth:sanctum')->group(function () {

    Route::apiResource('products', ProductController::class);

});