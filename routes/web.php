<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RoomController;
use App\Models\Announcement;
use App\Models\Room;
use Illuminate\Support\Facades\Route;

// Halaman utama MeetSpace
Route::get('/', function () {
    $announcementPreview = Announcement::query()
        ->orderByDesc('created_at')
        ->orderByDesc('id')
        ->limit(7)
        ->get();
    $hasMoreAnnouncements = $announcementPreview->count() > 6;
    $announcements = $announcementPreview->take(6);

    $rooms = Room::query()
        ->orderByRaw("CASE WHEN status = 'available' THEN 0 ELSE 1 END")
        ->orderBy('name')
        ->orderBy('id')
        ->limit(6)
        ->get();

    return view('welcome', compact('announcements', 'hasMoreAnnouncements', 'rooms'));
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
        ->middleware('throttle:login')
        ->name('login.store');

    // Reset kata sandi
    Route::get('/forgot-password', [PasswordResetController::class, 'create'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetController::class, 'store'])
        ->middleware('throttle:password-reset')
        ->name('password.email');

    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])
        ->name('password.reset');

    Route::post('/reset-password', [PasswordResetController::class, 'update'])
        ->middleware('throttle:password-reset')
        ->name('password.update');

    Route::get('/registration-status', [AuthController::class, 'showRegistrationStatus'])
        ->name('registration-status.show');

    Route::post('/registration-status', [AuthController::class, 'checkRegistrationStatus'])
        ->middleware('throttle:login')
        ->name('registration-status.check');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Route khusus Admin

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/registrations', [AdminController::class, 'registrations'])->name('registrations');

    Route::patch('/registrations/{user}/approve', [AdminController::class, 'approveRegistration'])->name('registrations.approve');

    Route::patch('/registrations/{user}/reject', [AdminController::class, 'rejectRegistration'])->name('registrations.reject');

    // Verifikasi pembayaran
    Route::get('/payments', [AdminController::class, 'payments'])
        ->name('payments');

    Route::patch('/payments/{payment}/approve', [AdminController::class, 'approvePayment'])
        ->name('payments.approve');

    Route::patch('/payments/{payment}/reject', [AdminController::class, 'rejectPayment'])
        ->name('payments.reject');

    Route::get('/payments/{payment}/proof', [PaymentController::class, 'proof'])
        ->name('payments.proof');

    // Manajemen Booking
    Route::get('/bookings', [AdminController::class, 'bookings'])
        ->name('bookings');

    Route::patch('/bookings/{booking}/approve', [AdminController::class, 'approveBooking'])
        ->name('bookings.approve');

    Route::patch('/bookings/{booking}/reject', [AdminController::class, 'rejectBooking'])
        ->name('bookings.reject');

    // Manajemen Ruangan
    Route::resource('rooms', RoomController::class)->except([
        'show',
    ]);

    // Manajemen Pengumuman
    Route::resource('announcements', AnnouncementController::class)
        ->except(['show']);
});

// Route khusus Karyawan

Route::middleware(['auth', 'employee'])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/dashboard', [EmployeeController::class, 'dashboard'])->name('dashboard');

    Route::get('/rooms', [EmployeeController::class, 'rooms'])->name('rooms');

    Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');

    Route::post('/bookings', [BookingController::class, 'store'])
        ->name('bookings.store');

    Route::get('/bookings', [BookingController::class, 'index'])
        ->name('bookings.index');

    // Pembayaran Booking
    Route::get('/bookings/{booking}/payment', [PaymentController::class, 'create'])
        ->name('payments.create');

    Route::post('/bookings/{booking}/payment', [PaymentController::class, 'store'])
        ->name('payments.store');

    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');

    // Melihat Pengumuman
    Route::get('/announcements', [AnnouncementController::class, 'employeeIndex'])
        ->name('announcements.index');
});
