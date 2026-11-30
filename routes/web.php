<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GarmentController;
use Illuminate\Support\Facades\Route;

// Admin Portal Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Virtual Mannequin Studio Routes (Requires Admin Login)
Route::middleware('auth')->group(function () {
    Route::get('/', [GarmentController::class, 'index'])->name('studio.index');
    Route::get('/studio/create', [GarmentController::class, 'create'])->name('studio.create');
    Route::get('/studio/history', [GarmentController::class, 'history'])->name('studio.history');
    Route::get('/profile', [AuthController::class, 'profile'])->name('admin.profile');
    Route::post('/profile', [AuthController::class, 'updateProfile'])->name('admin.profile.update');
    Route::post('/studio/try-on', [GarmentController::class, 'store'])->name('studio.store');
    Route::get('/studio/job/{id}', [GarmentController::class, 'show'])->name('studio.show');
    Route::get('/studio/job/{id}/status', [GarmentController::class, 'status'])->name('studio.status');
    Route::get('/studio/job/{id}/download-zip', [GarmentController::class, 'downloadZip'])->name('studio.downloadZip');
});
