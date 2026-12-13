<?php

use App\Http\Controllers\InboxController;
use App\Http\Controllers\PortfolioController;
use App\Http\Middleware\AdminBasicAuth;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('home');

Route::post('/contact', [PortfolioController::class, 'contact'])
    ->middleware('throttle:5,1')
    ->name('contact');

Route::middleware(AdminBasicAuth::class)->prefix('inbox')->name('inbox.')->group(function () {
    Route::get('/', [InboxController::class, 'index'])->name('index');
    Route::patch('/{message}', [InboxController::class, 'read'])->name('read');
    Route::delete('/{message}', [InboxController::class, 'destroy'])->name('destroy');
});
