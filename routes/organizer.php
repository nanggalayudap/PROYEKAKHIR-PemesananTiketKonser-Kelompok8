<?php

use App\Http\Controllers\Organizer\CheckInController as OrganizerCheckInController;
use App\Http\Controllers\Organizer\ConcertController as OrganizerConcertController;
use App\Http\Controllers\Organizer\DashboardController as OrganizerDashboardController;
use App\Http\Controllers\Organizer\OrderVerificationController as OrganizerOrderVerificationController;
use App\Http\Controllers\Organizer\ScannerController as OrganizerScannerController;
use App\Http\Controllers\Organizer\TicketTypeController as OrganizerTicketTypeController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:organizer', 'can:access-organizer'])
    ->prefix('organizer')
    ->name('organizer.')
    ->group(function () {
        Route::get('/dashboard', [OrganizerDashboardController::class, 'index'])->name('dashboard');

        // CRUD Konser milik EO
        Route::resource('concerts', OrganizerConcertController::class);

        // CRUD Kategori & Kuota Tiket per Konser
        Route::get('/concerts/{concert}/ticket-types', [OrganizerTicketTypeController::class, 'index'])
            ->middleware('can:manageTicketTypes,concert')
            ->name('ticket-types.index');
        Route::post('/concerts/{concert}/ticket-types', [OrganizerTicketTypeController::class, 'store'])
            ->middleware('can:manageTicketTypes,concert')
            ->name('ticket-types.store');
        Route::put('/concerts/{concert}/ticket-types/{ticketType}', [OrganizerTicketTypeController::class, 'update'])
            ->middleware('can:manageTicketTypes,concert')
            ->name('ticket-types.update');
        Route::delete('/concerts/{concert}/ticket-types/{ticketType}', [OrganizerTicketTypeController::class, 'destroy'])
            ->middleware('can:manageTicketTypes,concert')
            ->name('ticket-types.destroy');

        // Verifikasi Bukti Pembayaran
        Route::get('/orders', [OrganizerOrderVerificationController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrganizerOrderVerificationController::class, 'show'])
            ->middleware('can:view,order')
            ->name('orders.show');
        Route::patch('/orders/{order}/verify', [OrganizerOrderVerificationController::class, 'verify'])
            ->middleware('can:verify,order')
            ->name('orders.verify');

        // Validasi Check-In Gate
        Route::get('/check-in', [OrganizerCheckInController::class, 'index'])->name('checkin.index');
        Route::post('/check-in', [OrganizerCheckInController::class, 'store'])
            ->middleware('can:validate-ticket')
            ->name('checkin.store');

        // Manajemen Scanner & Kode Akses
        Route::get('/scanners', [OrganizerScannerController::class, 'index'])->name('scanners.index');
        Route::post('/scanners', [OrganizerScannerController::class, 'store'])->name('scanners.store');
        Route::put('/scanners/{scanner}', [OrganizerScannerController::class, 'update'])
            ->middleware('can:manageScanner,scanner')
            ->name('scanners.update');
        Route::patch('/scanners/{scanner}/toggle-status', [OrganizerScannerController::class, 'toggleStatus'])
            ->middleware('can:manageScanner,scanner')
            ->name('scanners.toggle-status');
        Route::delete('/scanners/{scanner}', [OrganizerScannerController::class, 'destroy'])
            ->middleware('can:manageScanner,scanner')
            ->name('scanners.destroy');

        Route::post('/scanner-codes', [OrganizerScannerController::class, 'storeCode'])->name('scanner-codes.store');
        Route::patch('/scanner-codes/{accessCode}/toggle', [OrganizerScannerController::class, 'toggleCode'])
            ->middleware('can:manage,accessCode')
            ->name('scanner-codes.toggle');
        Route::delete('/scanner-codes/{accessCode}', [OrganizerScannerController::class, 'destroyCode'])
            ->middleware('can:manage,accessCode')
            ->name('scanner-codes.destroy');
    });