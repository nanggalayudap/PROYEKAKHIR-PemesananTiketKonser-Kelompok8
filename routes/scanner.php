<?php

use App\Http\Controllers\Scanner\ScanController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:scanner', 'scanner.active'])
    ->prefix('scanner')
    ->name('scanner.')
    ->group(function () {
        Route::get('/', [ScanController::class, 'index'])->name('dashboard');
        Route::post('/api/validate', [ScanController::class, 'validateTicket'])->name('api.validate');
        Route::get('/api/history', [ScanController::class, 'history'])->name('api.history');
    });
