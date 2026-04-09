<?php

use App\Http\Controllers\Api\ChartController;
use App\Http\Controllers\Api\TokenController;
use Illuminate\Support\Facades\Route;

Route::post('/token/generate', [TokenController::class, 'generate']);
Route::post('/token/revoke', [TokenController::class, 'revoke'])->middleware('api.token');

Route::middleware('api.token')->group(function () {
    Route::get('/charts/status', [ChartController::class, 'statusChart']);
    Route::get('/charts/category', [ChartController::class, 'categoryChart']);
    Route::get('/charts/stats', [ChartController::class, 'stats']);
});
