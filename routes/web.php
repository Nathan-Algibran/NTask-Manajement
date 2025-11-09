<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

// ===============================
// REDIRECT ROOT KE DASHBOARD
// ===============================
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// ===============================
// AUTH ROUTES (Login, Register, Logout)
// ===============================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ===============================
// PROTECTED ROUTES (Login Diperlukan)
// ===============================
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Task CRUD
    Route::resource('tasks', TaskController::class);

    // Finance CRUD (tanpa show, edit, update)
    Route::resource('finances', FinanceController::class)->except(['show', 'edit', 'update']);

    // ===============================
    // FITUR TAMBAHAN FINANCE
    // ===============================

    // Reset semua income dan outcome bulan ini
    Route::post('/finances/reset', [FinanceController::class, 'resetMonth'])->name('finances.reset');

    // Lihat riwayat detail pemasukan & pengeluaran
    Route::get('/finances/history', [FinanceController::class, 'history'])->name('finances.history');
});
