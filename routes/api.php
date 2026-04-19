<?php

use Illuminate\Support\Facades\Route;
use Src\Interfaces\Http\Controllers\Api\PropertyController;
use Src\Interfaces\Http\Controllers\Api\ReviewController;

// Public Routes
Route::prefix('v1')->group(function () {
    
    // Property Search & Detail
    Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
    Route::get('/properties/{id}', [PropertyController::class, 'show'])->name('properties.show');

    // Seller Info & Properties
    Route::get('/sellers/{id}', [ReviewController::class, 'showSeller'])->name('seller.show');
    Route::get('/sellers/{id}/properties', [ReviewController::class, 'sellerProperties'])->name('seller.properties');

    // Protected Routes
    Route::middleware('auth:api')->group(function () {
        
        // Landlord ONLY: Đăng tin, quản lý tin
        Route::middleware('role:landlord')->group(function () {
            Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');
            // Route::put('/properties/{id}', ...);
        });

        // Tenant ONLY: Xem liên hệ
        Route::middleware('role:tenant')->group(function () {
            Route::get('/landlords/{id}/contact', [ContactController::class, 'showContact'])->name('landlord.contact');
        });

        // Cả 2 đều có quyền Chat (Landlord phản hồi, Tenant khởi tạo)
        Route::middleware('role:landlord,tenant')->group(function () {
            Route::post('/chat/messages', [ChatController::class, 'sendMessage'])->name('chat.send');
            Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
        });

        // SUPER ADMIN Routes
        Route::prefix('admin')->middleware('role:super-admin')->group(function () {
            // User Management
            Route::get('/users', [\Src\Interfaces\Http\Controllers\Admin\AdminUserController::class, 'index']);
            Route::patch('/users/{id}/status', [\Src\Interfaces\Http\Controllers\Admin\AdminUserController::class, 'updateStatus']);

            // Property Moderation
            Route::get('/properties/pending', [\Src\Interfaces\Http\Controllers\Admin\AdminPropertyController::class, 'pending']);
            Route::patch('/properties/{id}/moderate', [\Src\Interfaces\Http\Controllers\Admin\AdminPropertyController::class, 'moderate']);

            // Statistics
            Route::get('/statistics/growth', [\Src\Interfaces\Http\Controllers\Admin\AdminStatisticsController::class, 'growth']);
        });
    });
});
