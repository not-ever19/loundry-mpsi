<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaundryServiceController;
use App\Http\Controllers\LaundryTransactionController;
use App\Http\Controllers\PublicStatusController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionStatusController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/cek-status', [PublicStatusController::class, 'index'])->name('status.check');
Route::post('/cek-status', [PublicStatusController::class, 'check'])
    ->middleware('throttle:status-check')
    ->name('status.check.submit');

Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->middleware('guest')
    ->name('login');
Route::post('/login', [LoginController::class, 'login'])
    ->middleware(['guest', 'throttle:login'])
    ->name('login.store');
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:admin,petugas')
        ->name('dashboard');

    Route::get('/portal', [CustomerPortalController::class, 'index'])
        ->middleware('role:pelanggan')
        ->name('portal.index');
    Route::get('/portal/{transaction}', [CustomerPortalController::class, 'show'])
        ->middleware('role:pelanggan')
        ->name('portal.show');

    Route::middleware('role:admin,petugas')->group(function (): void {
        Route::resource('customers', CustomerController::class);
        Route::resource('transactions', LaundryTransactionController::class)
            ->only(['index', 'create', 'store', 'show']);
        Route::get('/transactions/{transaction}/note', [LaundryTransactionController::class, 'note'])
            ->name('transactions.note');
        Route::post('/transactions/{transaction}/status', [TransactionStatusController::class, 'update'])
            ->name('transactions.status.update');
    });

    Route::middleware('role:admin')->group(function (): void {
        Route::resource('users', UserController::class);
        Route::resource('services', LaundryServiceController::class);
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });
});
