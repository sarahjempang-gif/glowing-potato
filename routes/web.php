<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\AuthController;

Route::middleware('auth')->group(function () {
    Route::get('/', [QuoteController::class, 'index'])->name('home');
    Route::get('/api/quotes', [QuoteController::class, 'getQuotes'])->name('api.quotes');
    Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
    Route::get('/history', [QuoteController::class, 'history'])->name('quote.history');
});



