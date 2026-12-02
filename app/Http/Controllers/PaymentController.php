<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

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

    // Menampilkan halaman pembayaran pemesanan
    public function create(Request $request, Booking $booking): View|RedirectResponse
    {
        if ($booking->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke pemesanan ini.');
        }

        if ($booking->status !== 'approved') {
            return redirect()
                ->route('employee.bookings.index')
                ->with('error', 'Pembayaran hanya tersedia untuk pemesanan yang disetujui.');
        }

        $payment = $booking->payment;

        if ($payment && in_array($payment->status, ['pending', 'approved'])) {
            return redirect()
                ->route('employee.bookings.index')
                ->with('error', 'Pembayaran untuk pemesanan ini sudah dikirim atau disetujui.');
        }

        return view('employee.payments.create', compact('booking', 'payment'));
    }

    // Menyimpan bukti pembayaran
    public function store(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke pemesanan ini.');
        }

        if ($booking->status !== 'approved') {
            return redirect()
                ->route('employee.bookings.index')
                ->with('error', 'Pemesanan belum disetujui.');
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

        $path = $request->file('payment_proof')->store('payments', 'local');

        if ($path === false) {
            throw new \RuntimeException('Bukti pembayaran gagal disimpan.');
        }

        $previousPath = $payment?->payment_proof;

        Payment::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'amount' => $payment?->amount ?? $booking->amountForDisplay(),
                'payment_proof' => $path,
                'status' => 'pending',
            ]
        );

        if ($previousPath) {
            Storage::disk('local')->delete($previousPath);
            Storage::disk('public')->delete($previousPath);
        }

        return redirect()
            ->route('employee.bookings.index')
            ->with('success', 'Bukti pembayaran berhasil dikirim dan menunggu persetujuan Admin.');
    }

    /**
     * Menampilkan bukti pembayaran hanya kepada Admin.
     */
    public function proof(Payment $payment): BinaryFileResponse
    {
        $path = $payment->payment_proof;

        if (! is_string($path) || ! str_starts_with($path, 'payments/') || str_contains($path, '..')) {
            abort(404);
        }

        $disk = Storage::disk('local');

        if (! $disk->exists($path)) {
            $disk = Storage::disk('public');
        }

        if (! $disk->exists($path)) {
            abort(404);
        }

        $response = response()->file($disk->path($path), [
            'X-Content-Type-Options' => 'nosniff',
        ]);

        $response->setPrivate();
        $response->headers->addCacheControlDirective('no-store');

        return $response;
    }
}
