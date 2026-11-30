<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\TechWorkspaceController;
use Illuminate\Support\Facades\Route;

// Public / Auth Routes
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Technician Routes (Protected by role:tech)
    Route::prefix('tech')->name('tech.')->middleware('role:tech')->group(function () {
        Route::get('/workspace', [TechWorkspaceController::class, 'index'])->name('workspace');
        Route::get('/history', [TechWorkspaceController::class, 'history'])->name('history');
        Route::post('/tickets/{ticket}/claim', [TechWorkspaceController::class, 'claim'])->name('tickets.claim');
        Route::post('/tickets/{ticket}/release', [TechWorkspaceController::class, 'release'])->name('tickets.release');
        Route::post('/tickets/{ticket}/escalate', [TechWorkspaceController::class, 'escalate'])->name('tickets.escalate');
        Route::get('/tickets/{ticket}/resolve', [TechWorkspaceController::class, 'showResolve'])->name('tickets.resolve.form');
        Route::post('/tickets/{ticket}/resolve', [TechWorkspaceController::class, 'resolve'])->name('tickets.resolve');
        Route::get('/settings', [TechWorkspaceController::class, 'settings'])->name('settings');
        Route::post('/settings/password', [TechWorkspaceController::class, 'updatePassword'])->name('settings.password');
        Route::post('/settings/avatar', [TechWorkspaceController::class, 'updateAvatar'])->name('settings.avatar');
    });

    // Client Routes (Protected by role:client)
    Route::prefix('client')->name('client.')->middleware('role:client')->group(function () {
        Route::get('/dashboard', [ClientController::class, 'dashboard'])->name('dashboard');
        Route::post('/tickets', [ClientController::class, 'storeTicket'])->name('tickets.store');
        Route::get('/assets', [ClientController::class, 'assets'])->name('assets');
        Route::get('/settings', [ClientController::class, 'settings'])->name('settings');
        Route::post('/settings/password', [ClientController::class, 'updatePassword'])->name('settings.password');
        Route::post('/settings/avatar', [ClientController::class, 'updateAvatar'])->name('settings.avatar');
    });
});
