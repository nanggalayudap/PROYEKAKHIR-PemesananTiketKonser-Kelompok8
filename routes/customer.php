<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\DashboardController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\TicketController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/concerts', [CatalogController::class, 'index'])->name('concerts.index');
Route::get('/concerts/{concert:slug}', [CatalogController::class, 'show'])->name('concerts.show');
Route::view('/tentang-kami', 'customer.about')->name('about');
Route::view('/kebijakan-privasi', 'customer.privacy-policy')->name('privacy');

Route::middleware(['auth', 'role:customer', 'can:access-customer', 'prevent-back'])->group(function () {
    Route::get('/customer/dashboard', [DashboardController::class, 'index'])->name('customer.dashboard');
    Route::post('/concerts/{concert:slug}/checkout', [CheckoutController::class, 'store'])
        ->middleware(['can:purchase-ticket', 'profile.complete', 'throttle:20,1'])
        ->name('checkout.store');
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->middleware('can:view,order')
        ->name('orders.show');
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])
        ->middleware('can:delete,order')
        ->name('orders.destroy');
    Route::get('/orders/{order}/payment', [OrderController::class, 'payment'])
        ->middleware('can:pay,order')
        ->name('orders.payment');
    Route::post('/orders/{order}/snap-token', [OrderController::class, 'snapToken'])
        ->middleware(['can:pay,order', 'throttle:20,1'])
        ->name('orders.snap-token');
    Route::post('/orders/{order}/check-status', [OrderController::class, 'checkStatus'])
        ->middleware(['can:pay,order', 'throttle:20,1'])
        ->name('orders.check-status');
    Route::get('/orders/{order}/eticket', [OrderController::class, 'eticket'])
        ->middleware('can:viewEticket,order')
        ->name('orders.eticket');
});
