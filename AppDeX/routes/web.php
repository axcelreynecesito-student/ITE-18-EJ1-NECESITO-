<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdvancedPaymentController;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/rooms', [RoomController::class, 'view'])->name('rooms');
Route::get('/boarders', [TenantController::class, 'view'])->name('boarders');
Route::get('/payments', [PaymentController::class, 'view'])->name('payments');
Route::get('/invoices', [InvoiceController::class, 'view'])->name('invoices');
Route::get('/analytics', [DashboardController::class, 'analytics'])->name('analytics');

// Web API routes for Blade views
Route::post('/invoices', [InvoiceController::class, 'store'])->name('invoices.store');
Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');

Route::post('/rooms', [RoomController::class, 'store'])->name('rooms.store');
Route::put('/rooms/{room}', [RoomController::class, 'update'])->name('rooms.update');
Route::delete('/rooms/{room}', [RoomController::class, 'destroy'])->name('rooms.destroy');

Route::post('/tenants', [TenantController::class, 'store'])->name('tenants.store');
Route::put('/tenants/{tenant}', [TenantController::class, 'update'])->name('tenants.update');
Route::delete('/tenants/{tenant}', [TenantController::class, 'destroy'])->name('tenants.destroy');

// Serve the React SPA for all non-API routes
Route::view('/', 'spa');
Route::view('/{any}', 'spa')->where('any', '^(?!api).*$');
