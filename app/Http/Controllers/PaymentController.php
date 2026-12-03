<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Builder;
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
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:unpaid,pending,approved,rejected'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
            'sort' => ['nullable', 'in:newest,oldest'],
        ]);
        $search = trim($validated['search'] ?? '');
        $sort = $validated['sort'] ?? 'newest';
        $direction = $sort === 'oldest' ? 'asc' : 'desc';

        $query = Booking::with(['room', 'payment'])
            ->where('user_id', $request->user()->id)
            ->when($search !== '', function (Builder $query) use ($search): void {
                $pattern = "%{$search}%";

                $query->where(function (Builder $query) use ($pattern): void {
                    $query->whereHas('room', function (Builder $roomQuery) use ($pattern): void {
                        $roomQuery->where('name', 'like', $pattern)
                            ->orWhere('location', 'like', $pattern);
                    })->orWhere('booking_date', 'like', $pattern);
                });
            })
            ->when($validated['status'] ?? null, function (Builder $query, string $status): void {
                if ($status === 'unpaid') {
                    $query->whereDoesntHave('payment');

                    return;
                }

                $query->whereHas('payment', function (Builder $paymentQuery) use ($status): void {
                    $paymentQuery->where('status', $status);
                });
            })
            ->when($validated['date_from'] ?? null, function (Builder $query, string $dateFrom): void {
                $query->whereDate('booking_date', '>=', $dateFrom);
            })
            ->when($validated['date_to'] ?? null, function (Builder $query, string $dateTo): void {
                $query->whereDate('booking_date', '<=', $dateTo);
            })
            ->orderBy('booking_date', $direction)
            ->orderByDesc('id');
        $bookings = $query
            ->paginate(10)
            ->withQueryString();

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
