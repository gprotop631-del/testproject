<?php

use App\Http\Controllers\StatsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/stats/login', [StatsController::class, 'loginForm'])->name('stats.login');
Route::post('/stats/login', [StatsController::class, 'login']);
Route::get('/stats/logout', [StatsController::class, 'logout'])->name('stats.logout');

Route::middleware('stats.auth')->group(function () {
    Route::get('/stats', [StatsController::class, 'index'])->name('stats.index');
});
