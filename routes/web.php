<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard Real-Time (Admin & Manajer)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Akses Lihat (Admin & Manajer)
    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');

    // Akses Kelola / CRUD (Khusus Admin)
    Route::middleware('role:admin')->group(function () {
        Route::post('/members', [MemberController::class, 'store'])->name('members.store');
        Route::put('/members/{member}', [MemberController::class, 'update'])->name('members.update');
        Route::delete('/members/{member}', [MemberController::class, 'destroy'])->name('members.destroy');

        Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
        Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');

        // Kelola Menu Makanan & Minuman (Khusus Admin)
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::patch('/products/{product}/toggle', [ProductController::class, 'toggle'])->name('products.toggle');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

        Route::post('/attendances', [AttendanceController::class, 'store'])->name('attendances.store');
        Route::delete('/attendances/{attendance}', [AttendanceController::class, 'destroy'])->name('attendances.destroy');

        // Pengaturan Tampilan, Sistem & Manajemen Data (Khusus Admin)
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::post('/settings/reset', [SettingController::class, 'reset'])->name('settings.reset');
        Route::post('/settings/clear-data', [SettingController::class, 'clearData'])->name('settings.clear-data');
        Route::post('/settings/seed-dummy', [SettingController::class, 'seedDummy'])->name('settings.seed-dummy');
    });
});

// Fitur Ubah Password (Admin & Manajer)
Route::middleware('auth')->put('/profile/password', [\App\Http\Controllers\PasswordController::class, 'update'])
    ->name('profile.password.update');
