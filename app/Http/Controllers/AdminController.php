<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Menampilkan dashboard Admin.
     */
    public function dashboard(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:pending,approved,rejected'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
            'sort' => ['nullable', 'in:newest,oldest'],
        ]);
        $search = trim($validated['search'] ?? '');
        $sort = $validated['sort'] ?? 'newest';
        $direction = $sort === 'oldest' ? 'asc' : 'desc';

        $totalEmployees = User::where('role', 'karyawan')->count();

        $pendingRegistrations = User::where('role', 'karyawan')
            ->where('registration_status', 'pending')
            ->count();

        $approvedRegistrations = User::where('role', 'karyawan')
            ->where('registration_status', 'approved')
            ->count();

        $latestBookings = Booking::with(['user', 'room', 'payment'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $pattern = "%{$search}%";

                $query->where(function (Builder $query) use ($pattern): void {
                    $query->whereHas('user', function (Builder $userQuery) use ($pattern): void {
                        $userQuery->where('name', 'like', $pattern)
                            ->orWhere('email', 'like', $pattern);
                    })->orWhereHas('room', function (Builder $roomQuery) use ($pattern): void {
                        $roomQuery->where('name', 'like', $pattern)
                            ->orWhere('location', 'like', $pattern);
                    });
                });
            })
            ->when($validated['status'] ?? null, function (Builder $query, string $status): void {
                $query->where('status', $status);
            })
            ->when($validated['date_from'] ?? null, function (Builder $query, string $dateFrom): void {
                $query->whereDate('booking_date', '>=', $dateFrom);
            })
            ->when($validated['date_to'] ?? null, function (Builder $query, string $dateTo): void {
                $query->whereDate('booking_date', '<=', $dateTo);
            })
            ->orderBy('booking_date', $direction)
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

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
    public function registrations(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:pending,approved,rejected'],
            'sort' => ['nullable', 'in:newest,oldest,name_asc,name_desc'],
        ]);
        $search = trim($validated['search'] ?? '');
        $sort = $validated['sort'] ?? 'newest';
        [$sortColumn, $sortDirection] = match ($sort) {
            'oldest' => ['created_at', 'asc'],
            'name_asc' => ['name', 'asc'],
            'name_desc' => ['name', 'desc'],
            default => ['created_at', 'desc'],
        };

        $registrations = User::query()
            ->where('role', 'karyawan')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($validated['status'] ?? null, function (Builder $query, string $status): void {
                $query->where('registration_status', $status);
            })
            ->orderBy($sortColumn, $sortDirection)
            ->orderBy('id', $sort === 'oldest' || $sort === 'name_asc' ? 'asc' : 'desc')
            ->paginate(10)
            ->withQueryString();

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
    public function bookings(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:pending,approved,rejected'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
            'sort' => ['nullable', 'in:newest,oldest'],
        ]);
        $search = trim($validated['search'] ?? '');
        $sort = $validated['sort'] ?? 'newest';
        $direction = $sort === 'oldest' ? 'asc' : 'desc';

        $bookings = Booking::with(['user', 'room', 'payment'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $pattern = "%{$search}%";

                $query->where(function (Builder $query) use ($pattern): void {
                    $query->where('booking_date', 'like', $pattern)
                        ->orWhereHas('user', function (Builder $userQuery) use ($pattern): void {
                            $userQuery->where('name', 'like', $pattern)
                                ->orWhere('email', 'like', $pattern);
                        })
                        ->orWhereHas('room', function (Builder $roomQuery) use ($pattern): void {
                            $roomQuery->where('name', 'like', $pattern)
                                ->orWhere('location', 'like', $pattern);
                        });
                });
            })
            ->when($validated['status'] ?? null, function (Builder $query, string $status): void {
                $query->where('status', $status);
            })
            ->when($validated['date_from'] ?? null, function (Builder $query, string $dateFrom): void {
                $query->whereDate('booking_date', '>=', $dateFrom);
            })
            ->when($validated['date_to'] ?? null, function (Builder $query, string $dateTo): void {
                $query->whereDate('booking_date', '<=', $dateTo);
            })
            ->orderBy('booking_date', $direction)
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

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
    public function payments(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:pending,approved,rejected'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
            'sort' => ['nullable', 'in:newest,oldest'],
        ]);
        $search = trim($validated['search'] ?? '');
        $sort = $validated['sort'] ?? 'newest';
        $direction = $sort === 'oldest' ? 'asc' : 'desc';

        $payments = Payment::with(['booking.user', 'booking.room'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $pattern = "%{$search}%";

                $query->whereHas('booking', function (Builder $bookingQuery) use ($pattern): void {
                    $bookingQuery->whereHas('user', function (Builder $userQuery) use ($pattern): void {
                        $userQuery->where('name', 'like', $pattern)
                            ->orWhere('email', 'like', $pattern);
                    })->orWhereHas('room', function (Builder $roomQuery) use ($pattern): void {
                        $roomQuery->where('name', 'like', $pattern)
                            ->orWhere('location', 'like', $pattern);
                    });
                });
            })
            ->when($validated['status'] ?? null, function (Builder $query, string $status): void {
                $query->where('status', $status);
            })
            ->when($validated['date_from'] ?? null, function (Builder $query, string $dateFrom): void {
                $query->whereDate('created_at', '>=', $dateFrom);
            })
            ->when($validated['date_to'] ?? null, function (Builder $query, string $dateTo): void {
                $query->whereDate('created_at', '<=', $dateTo);
            })
            ->orderBy('created_at', $direction)
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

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
