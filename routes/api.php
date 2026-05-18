<?php

use App\Http\Controllers\JokeController;
use App\Http\Controllers\VisitorController;
use Illuminate\Support\Facades\Route;

Route::middleware('cors')->group(function () {
    Route::get('/jokes', [JokeController::class, 'index']);
    Route::post('/visit', [VisitorController::class, 'store']);
    Route::get('/visit/stats', [VisitorController::class, 'stats']);
});
