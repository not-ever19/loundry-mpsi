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

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])
    ->middleware('throttle:login')
    ->name('login.store');
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

Route::middleware(['guard:pelanggan', 'auth:pelanggan,web', 'role:pelanggan'])->group(function (): void {
    Route::get('/portal', [CustomerPortalController::class, 'index'])->name('portal.index');
    Route::get('/portal/{transaction}', [CustomerPortalController::class, 'show'])->name('portal.show');
});

Route::prefix('petugas')->name('petugas.')->middleware(['guard:petugas', 'auth:petugas,web', 'role:petugas'])->group(function (): void {
    Route::get('/cek-status', [PublicStatusController::class, 'index'])->name('status.check');
    Route::post('/cek-status', [PublicStatusController::class, 'check'])
        ->middleware('throttle:status-check')
        ->name('status.check.submit');
    Route::resource('customers', CustomerController::class);
    Route::resource('transactions', LaundryTransactionController::class)
        ->only(['index', 'create', 'store', 'show']);
    Route::get('/transactions/{transaction}/note', [LaundryTransactionController::class, 'note'])
        ->name('transactions.note');
    Route::post('/transactions/{transaction}/status', [TransactionStatusController::class, 'update'])
        ->name('transactions.status.update');
});

Route::prefix('admin')->name('admin.')->middleware(['guard:admin', 'auth:admin,web', 'role:admin'])->group(function (): void {
    Route::get('/cek-status', [PublicStatusController::class, 'index'])->name('status.check');
    Route::post('/cek-status', [PublicStatusController::class, 'check'])
        ->middleware('throttle:status-check')
        ->name('status.check.submit');
    Route::resource('customers', CustomerController::class);
    Route::resource('transactions', LaundryTransactionController::class)
        ->only(['index', 'create', 'store', 'show']);
    Route::get('/transactions/{transaction}/note', [LaundryTransactionController::class, 'note'])
        ->name('transactions.note');
    Route::post('/transactions/{transaction}/status', [TransactionStatusController::class, 'update'])
        ->name('transactions.status.update');
});

Route::middleware(['guard:admin', 'auth:admin,web', 'role:admin'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', UserController::class);
    Route::resource('services', LaundryServiceController::class);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});

Route::middleware(['auth:admin,petugas,web', 'role:admin,petugas'])->group(function (): void {
    Route::resource('customers', CustomerController::class);
    Route::resource('transactions', LaundryTransactionController::class)
        ->only(['index', 'create', 'store', 'show']);
    Route::get('/transactions/{transaction}/note', [LaundryTransactionController::class, 'note'])
        ->name('transactions.note');
    Route::post('/transactions/{transaction}/status', [TransactionStatusController::class, 'update'])
        ->name('transactions.status.update');
});
