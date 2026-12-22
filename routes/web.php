<?php

use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('throttle:10,1')->group(function (): void {
    Route::get('/login', [PortalController::class, 'showLogin'])->name('login');
    Route::post('/login', [PortalController::class, 'login'])->name('login.submit');
});

Route::middleware(['portal.access', 'employee.active'])->group(function (): void {
    Route::get('/portal', [PortalController::class, 'portal'])->name('portal');
    Route::post('/portal/note', [PortalController::class, 'storeNote'])
        ->middleware('throttle:5,1')
        ->name('portal.note');
    Route::post('/logout', [PortalController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function (): void {
        Route::get('/admin/dashboard', [PortalController::class, 'adminDashboard'])->name('admin.dashboard');
    });
});
