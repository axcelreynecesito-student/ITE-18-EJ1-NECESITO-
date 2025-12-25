<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdvancedPaymentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HealthController;
use App\Http\Middleware\AdminOnlyMiddleware;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes (no authentication required)

// Health check endpoints
Route::get('/health', [HealthController::class, 'index']);
Route::get('/health/database', [HealthController::class, 'database']);
Route::get('/health/cache', [HealthController::class, 'cache']);
Route::get('/health/system', [HealthController::class, 'system']);

// Authentication endpoints
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Sanctum-protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Authentication
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::put('/auth/profile', [AuthController::class, 'updateProfile']);

    // Dashboard and Analytics
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
    Route::get('/analytics/revenue', [DashboardController::class, 'revenue']);

    // Room Management (read)
    Route::get('/rooms', [RoomController::class, 'index']);
    Route::get('/rooms/available', [RoomController::class, 'available']);
    Route::get('/rooms/{room}/occupancy', [RoomController::class, 'occupancy']);
    Route::get('/rooms/{room}', [RoomController::class, 'show']);

    // Tenant Management (read/self)
    Route::get('/tenants', [TenantController::class, 'index']);
    Route::get('/tenants/{tenant}', [TenantController::class, 'show']);
    Route::get('/tenant/invoices', [TenantController::class, 'invoices']);
    Route::get('/tenant/payments', [TenantController::class, 'payments']);

    // Invoice Management (read)
    Route::get('/invoices', [InvoiceController::class, 'index']);
    Route::get('/invoices/overdue', [InvoiceController::class, 'overdue']);
    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show']);
    Route::get('/invoices/{invoice}/items', [InvoiceController::class, 'items']);

    // Payment Management
    Route::get('/payments', [PaymentController::class, 'index']);
    Route::post('/payments', [PaymentController::class, 'store']);
    Route::delete('/payments/{payment}', [PaymentController::class, 'destroy']);
    Route::get('/payments/overdue', [PaymentController::class, 'overdue']);
    Route::get('/payments/statistics', [PaymentController::class, 'statistics']);
    Route::get('/payments/{payment}', [PaymentController::class, 'show']);
    Route::put('/payments/{payment}', [PaymentController::class, 'update']);
    Route::put('/payments/{payment}/status', [PaymentController::class, 'updateStatus']);

    // Advanced Payment Management
    Route::get('/advanced-payments', [AdvancedPaymentController::class, 'index']);
    Route::post('/advanced-payments', [AdvancedPaymentController::class, 'store']);
    Route::delete('/advanced-payments/{advancedPayment}', [AdvancedPaymentController::class, 'destroy']);
    Route::get('/advanced-payments/statistics', [AdvancedPaymentController::class, 'statistics']);
    Route::get('/advanced-payments/{advancedPayment}', [AdvancedPaymentController::class, 'show']);

    // Room Management (Write)
    Route::post('/rooms', [RoomController::class, 'store']);
    Route::put('/rooms/{room}', [RoomController::class, 'update']);
    Route::delete('/rooms/{room}', [RoomController::class, 'destroy']);

    // Tenant Management (Write)
    Route::post('/tenants', [TenantController::class, 'store']);
    Route::put('/tenants/{tenant}', [TenantController::class, 'update']);
    Route::delete('/tenants/{tenant}', [TenantController::class, 'destroy']);

    // Invoice Management (Write)
    Route::post('/invoices', [InvoiceController::class, 'store']);
    Route::put('/invoices/{invoice}', [InvoiceController::class, 'update']);
    Route::delete('/invoices/{invoice}', [InvoiceController::class, 'destroy']);
});
