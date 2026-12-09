<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\LiveSyncController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\TechWorkspaceController;
use Illuminate\Support\Facades\Route;

// Public / Auth Routes
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Unified Database Notification Routes (All Authenticated Portals)
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');

    // Lightweight Smart Auto-Sync Fingerprint Endpoint
    Route::get('/live-sync/state', [LiveSyncController::class, 'state'])->name('live-sync.state');

    // Admin Portal Routes (Strictly Protected by auth + role:admin)
    Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/tickets/resolved', [AdminController::class, 'resolvedTickets'])->name('tickets.resolved');
        Route::post('/tickets/{ticket}/assign', [AdminController::class, 'assignTicket'])->name('tickets.assign');
        Route::post('/tickets/{ticket}/unassign', [AdminController::class, 'unassignTicket'])->name('tickets.unassign');

        Route::get('/companies', [AdminController::class, 'companies'])->name('companies.index');
        Route::post('/companies', [AdminController::class, 'storeCompany'])->name('companies.store');
        Route::put('/companies/{company}', [AdminController::class, 'updateCompany'])->name('companies.update');
        Route::delete('/companies/{company}', [AdminController::class, 'destroyCompany'])->name('companies.destroy');

        Route::get('/assets', [AdminController::class, 'assets'])->name('assets.index');
        Route::post('/assets', [AdminController::class, 'storeAsset'])->name('assets.store');
        Route::put('/assets/{asset}', [AdminController::class, 'updateAsset'])->name('assets.update');

        Route::get('/users', [AdminController::class, 'users'])->name('users.index');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');

        Route::get('/sla-reports', [AdminController::class, 'slaReports'])->name('sla.reports');
    });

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
        Route::delete('/tickets/{ticket}', [ClientController::class, 'destroyTicket'])->name('tickets.destroy');
        Route::get('/assets', [ClientController::class, 'assets'])->name('assets');
        Route::get('/settings', [ClientController::class, 'settings'])->name('settings');
        Route::post('/settings/password', [ClientController::class, 'updatePassword'])->name('settings.password');
        Route::post('/settings/avatar', [ClientController::class, 'updateAvatar'])->name('settings.avatar');
    });
});
