<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

// Halaman utama MeetSpace
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Route untuk pengguna yang belum login
Route::middleware('guest')->group(function () {

    // Registrasi
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Route khusus Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('dashboard');

    // Daftar pendaftaran karyawan
    Route::get('/registrations', [AdminController::class, 'registrations'])
        ->name('registrations');

    // Menyetujui pendaftaran
    Route::patch('/registrations/{user}/approve', [AdminController::class, 'approveRegistration'])
        ->name('registrations.approve');

    // Menolak pendaftaran
    Route::patch('/registrations/{user}/reject', [AdminController::class, 'rejectRegistration'])
        ->name('registrations.reject');

});
