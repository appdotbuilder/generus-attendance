<?php

use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;

Route::get('/health-check', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
    ]);
})->name('health-check');

// Main application routes using resource pattern
Route::resource('attendance', AttendanceController::class)->only(['index', 'store', 'show', 'destroy']);

// Convenient aliases
Route::get('/', [AttendanceController::class, 'index'])->name('home');
Route::get('/dashboard', function() {
    return app(AttendanceController::class)->show(1);
})->name('dashboard');

// Keep original auth routes for Laravel Breeze compatibility (if needed)
require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
