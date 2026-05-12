<?php

use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\PanicController;
use App\Http\Controllers\IncidentController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/', [MonitoringController::class, 'index'])->name('dashboard');
    Route::get('/api/guards', [MonitoringController::class, 'getGuards']);
    Route::post('/api/update-location', [MonitoringController::class, 'updateLocation']);
    Route::post('/api/toggle-emergency', [MonitoringController::class, 'toggleEmergency']);

    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings/account', [SettingsController::class, 'updateAccount'])->name('settings.account');
    Route::post('/settings/app', [SettingsController::class, 'updateApp'])->name('settings.app');
    Route::get('/settings/users', [SettingsController::class, 'users'])->name('settings.users');
    Route::post('/settings/users', [SettingsController::class, 'storeUser'])->name('settings.users.store');
    Route::post('/settings/users/{id}/reset', [SettingsController::class, 'resetDevices'])->name('settings.users.reset');

    Route::get('/panic', [PanicController::class, 'index'])->name('panic');
    Route::post('/api/panic/trigger', [PanicController::class, 'trigger'])->name('panic.trigger');
    Route::get('/api/panic/alerts', [PanicController::class, 'getActiveAlerts'])->name('panic.alerts');
    Route::post('/api/panic/update', [PanicController::class, 'updateStatus'])->name('panic.update');

    Route::get('/incidents', [IncidentController::class, 'index'])->name('incidents.index');
    Route::get('/incidents/{id}', [IncidentController::class, 'show'])->name('incidents.show');
});
