<?php

use Illuminate\Support\Facades\Route;
use Src\Interfaces\Http\Controllers\Api\PropertyController;

// Public Routes
Route::prefix('v1')->group(function () {
    // Auth Routes (Login/Register sẽ được triển khai trong Auth Domain)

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
        });
    });
});
