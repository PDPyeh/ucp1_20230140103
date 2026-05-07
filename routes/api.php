<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/product', [ProductApiController::class, 'store']);
});

Route::get('/product/{id}', [ProductApiController::class, 'show']);

Route::post('/login', [AuthController::class, 'getToken']);
