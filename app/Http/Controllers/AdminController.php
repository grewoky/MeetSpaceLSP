<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Menampilkan dashboard Admin.
     */
    public function dashboard(): View
    {
        $totalEmployees = User::where('role', 'karyawan')->count();

        $pendingRegistrations = User::where('role', 'karyawan')
            ->where('registration_status', 'pending')
            ->count();

        $approvedRegistrations = User::where('role', 'karyawan')
            ->where('registration_status', 'approved')
            ->count();

        $latestBookings = Booking::with(['user', 'room', 'payment'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalEmployees',
            'pendingRegistrations',
            'approvedRegistrations',
            'latestBookings',
        ));
    }

    /**
     * Menampilkan daftar pendaftaran karyawan.
     */
    public function registrations(): View
    {
        $registrations = User::where('role', 'karyawan')
            ->latest()
            ->get();

        return view('admin.registrations', compact('registrations'));
    }

    /**
     * Menyetujui pendaftaran karyawan.
     */
    public function approveRegistration(User $user): RedirectResponse
    {
        if ($user->role !== 'karyawan') {
            abort(404);
        }

        if ($user->registration_status !== 'pending') {
            return redirect()->route('admin.registrations')
                ->with('error', 'Pendaftaran ini sudah diproses sebelumnya.');
        }

        $user->registration_status = 'approved';
        $user->save();

        return redirect()->route('admin.registrations')
            ->with('success', 'Pendaftaran karyawan berhasil disetujui.');
    }

    /**
     * Menolak pendaftaran karyawan.
     */
    public function rejectRegistration(User $user): RedirectResponse
    {
        if ($user->role !== 'karyawan') {
            abort(404);
        }

        if ($user->registration_status !== 'pending') {
            return redirect()->route('admin.registrations')
                ->with('error', 'Pendaftaran ini sudah diproses sebelumnya.');
        }

        $user->registration_status = 'rejected';
        $user->save();

        return redirect()->route('admin.registrations')
            ->with('success', 'Pendaftaran karyawan berhasil ditolak.');
    }

    /**
     * Menampilkan daftar pengajuan booking ruangan.
     */
    public function bookings(): View
    {
        $bookings = Booking::with(['user', 'room', 'payment'])
            ->latest()
            ->get();

        return view('admin.bookings', compact('bookings'));
    }

    /**
     * Menyetujui pengajuan booking.
     */
    public function approveBooking(Booking $booking): RedirectResponse
    {
        if ($booking->status !== 'pending') {
            return redirect()->route('admin.bookings')
                ->with('error', 'Pemesanan ini sudah diproses sebelumnya.');
        }

        $booking->status = 'approved';
        $booking->save();

        return redirect()->route('admin.bookings')
            ->with('success', 'Pemesanan berhasil disetujui.');
    }

    /**
     * Menolak pengajuan booking.
     */
    public function rejectBooking(Booking $booking): RedirectResponse
    {
        if ($booking->status !== 'pending') {
            return redirect()->route('admin.bookings')
                ->with('error', 'Pemesanan ini sudah diproses sebelumnya.');
        }

        $booking->status = 'rejected';
        $booking->save();

        return redirect()->route('admin.bookings')
            ->with('success', 'Pemesanan berhasil ditolak.');
    }

    /**
     * Menampilkan daftar pembayaran karyawan.
     */
    public function payments(): View
    {
        $payments = Payment::with([
            'booking.user',
            'booking.room',
        ])->latest()->get();

        return view('admin.payments', compact('payments'));
    }

    /**
     * Menyetujui pembayaran karyawan.
     */
    public function approvePayment(Payment $payment): RedirectResponse
    {
        if ($payment->status !== 'pending') {
            return redirect()->route('admin.payments')
                ->with('error', 'Pembayaran ini sudah diproses sebelumnya.');
        }

        $payment->status = 'approved';
        $payment->save();

        return redirect()->route('admin.payments')
            ->with('success', 'Pembayaran berhasil disetujui.');
    }

    /**
     * Menolak pembayaran karyawan.
     */
    public function rejectPayment(Payment $payment): RedirectResponse
    {
        if ($payment->status !== 'pending') {
            return redirect()->route('admin.payments')
                ->with('error', 'Pembayaran ini sudah diproses sebelumnya.');
        }

        $payment->status = 'rejected';
        $payment->save();

        return redirect()->route('admin.payments')
            ->with('success', 'Pembayaran berhasil ditolak.');
    }
}
