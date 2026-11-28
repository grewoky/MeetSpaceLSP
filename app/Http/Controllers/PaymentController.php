<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentController extends Controller
{
    // Menampilkan riwayat pembayaran karyawan
    public function index(Request $request): View
    {
        $bookings = Booking::with(['room', 'payment'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('employee.payments.index', compact('bookings'));
    }

    // Menampilkan halaman pembayaran
    public function create(Request $request, Booking $booking): View|RedirectResponse
    {
        if ($booking->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke booking ini.');
        }

        if ($booking->status !== 'approved') {
            return redirect()
                ->route('employee.bookings.index')
                ->with('error', 'Pembayaran hanya tersedia untuk booking yang disetujui.');
        }

        $payment = $booking->payment;

        if ($payment && in_array($payment->status, ['pending', 'approved'])) {
            return redirect()
                ->route('employee.bookings.index')
                ->with('error', 'Pembayaran booking ini sudah dikirim atau disetujui.');
        }

        return view('employee.payments.create', compact('booking', 'payment'));
    }

    // Menyimpan bukti pembayaran
    public function store(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke booking ini.');
        }

        if ($booking->status !== 'approved') {
            return redirect()
                ->route('employee.bookings.index')
                ->with('error', 'Booking belum disetujui.');
        }

        $payment = $booking->payment;

        if ($payment && in_array($payment->status, ['pending', 'approved'])) {
            return redirect()
                ->route('employee.bookings.index')
                ->with('error', 'Pembayaran sudah dikirim atau disetujui.');
        }

        $validated = $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $path = $request->file('payment_proof')->store('payments', 'public');

        Payment::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'amount' => 50000,
                'payment_proof' => $path,
                'status' => 'pending',
            ]
        );

        return redirect()
            ->route('employee.bookings.index')
            ->with('success', 'Bukti pembayaran berhasil dikirim dan menunggu verifikasi Admin.');
    }
}
