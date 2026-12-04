<?php

use App\Http\Controllers\Admin\ConcertController as AdminConcertController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->hasRole('organizer')) {
        return redirect()->route('organizer.dashboard');
    }

    if ($user->hasRole('scanner')) {
        return redirect()->route('scanner.dashboard');
    }

    return redirect()->route('home');
})->middleware(['auth', 'verified', 'prevent-back'])->name('dashboard');

// admin

Route::middleware(['auth', 'role:admin', 'can:access-admin', 'prevent-back'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('users', AdminUserController::class)->except(['show']);
        Route::patch('/users/{user}/approve-eo', [AdminUserController::class, 'approveOrganizer'])->name('users.approve-eo');
        Route::patch('/users/{user}/reject-eo', [AdminUserController::class, 'rejectOrganizer'])->name('users.reject-eo');

        Route::get('/concerts', [AdminConcertController::class, 'index'])->name('concerts.index');
        Route::get('/concerts/{concert}', [AdminConcertController::class, 'show'])->name('concerts.show');
        Route::patch('/concerts/{concert}/status', [AdminConcertController::class, 'updateStatus'])->name('concerts.update-status');

        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    });

Route::middleware(['auth', 'prevent-back'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/midtrans/notification', [MidtransWebhookController::class, 'handle'])
    ->name('midtrans.notification');

require __DIR__.'/customer.php';
require __DIR__.'/auth.php';
require __DIR__.'/organizer.php';
require __DIR__.'/scanner.php';
