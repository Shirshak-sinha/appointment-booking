<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root to login
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('customer.appointments.create');
    }
    return redirect()->route('login');
});

// Auth Routes (Guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Customer Routes
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/appointments', [CustomerController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create', [CustomerController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [CustomerController::class, 'store'])->name('appointments.store');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/appointments', [AdminController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/export', [AdminController::class, 'export'])->name('appointments.export');
    Route::get('/appointments/{appointment}', [AdminController::class, 'show'])->name('appointments.show');
    Route::put('/appointments/{appointment}', [AdminController::class, 'update'])->name('appointments.update');
});
