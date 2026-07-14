<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WebhookClientController;
use App\Http\Controllers\WaDeviceController;

// Auth Routes
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::post('/send-wa', [AdminController::class, 'sendWA']);

    // CRUD WA Devices
    Route::resource('wa-devices', WaDeviceController::class)->only(['index', 'store', 'destroy']);
    Route::get('/wa-devices/{session_id}/status', [WaDeviceController::class, 'getStatus']);

    // CRUD Webhook Clients
    Route::resource('webhook-clients', WebhookClientController::class)->except(['index', 'create', 'show', 'edit']);
});
