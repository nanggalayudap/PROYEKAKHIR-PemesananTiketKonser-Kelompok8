<?php

use App\Http\Controllers\Scanner\ScanController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:scanner', 'scanner.active', 'can:access-scanner', 'prevent-back'])
    ->prefix('scanner')
    ->name('scanner.')
    ->group(function () {
        Route::get('/', [ScanController::class, 'index'])->name('dashboard');
        Route::post('/api/validate', [ScanController::class, 'validateTicket'])
            ->middleware(['can:validate-ticket', 'throttle:scanner-validate'])
            ->name('api.validate');
        Route::get('/api/history', [ScanController::class, 'history'])->name('api.history');
    });
