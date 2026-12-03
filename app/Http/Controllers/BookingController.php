<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    // Menampilkan formulir pemesanan ruangan
    public function create(Request $request): View
    {
        $rooms = Room::where('status', 'available')
            ->orderBy('name')
            ->get();

        $nowWib = Carbon::now('Asia/Jakarta');

        return view('employee.bookings.create', [
            'rooms' => $rooms,
            'selectedRoomId' => $request->query('room_id'),
            'todayWib' => $nowWib->toDateString(),
            'currentTimeWib' => $nowWib->format('H:i'),
        ]);
    }

    // Menampilkan riwayat pemesanan milik karyawan yang sedang login
    public function index(Request $request): View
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
                $query->where('status', $status);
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

        return view('employee.bookings.index', compact('bookings'));
    }

    // Menyimpan pengajuan booking
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'booking_date' => ['required', 'date_format:Y-m-d'],
            'start_time' => ['required', 'date_format:H:i'],
            'duration' => ['required', 'integer', 'min:1', 'max:14'],
        ], [
            'room_id.required' => 'Silakan pilih ruangan.',
            'room_id.exists' => 'Ruangan yang dipilih tidak ditemukan.',
            'booking_date.date_format' => 'Tanggal pemesanan tidak valid.',
            'duration.required' => 'Silakan pilih durasi pemesanan.',
            'duration.integer' => 'Durasi pemesanan harus berupa jam bulat.',
            'duration.min' => 'Durasi pemesanan minimal 1 jam.',
        ]);

        $timezone = 'Asia/Jakarta';
        $nowWib = Carbon::now($timezone);
        $bookingDate = Carbon::createFromFormat('!Y-m-d', $validated['booking_date'], $timezone);

        if ($bookingDate->lt($nowWib->copy()->startOfDay())) {
            throw ValidationException::withMessages([
                'booking_date' => 'Tanggal pemesanan tidak boleh di masa lalu.',
            ]);
        }

        $startTime = Carbon::createFromFormat('!H:i', $validated['start_time'], $timezone);

        if ($startTime->minute !== 0 || $startTime->hour < 8 || $startTime->hour > 21) {
            throw ValidationException::withMessages([
                'start_time' => 'Jam mulai harus berada di antara pukul 08.00 dan 21.00 dengan interval satu jam.',
            ]);
        }

        $duration = (int) $validated['duration'];

        if ($startTime->hour + $duration > 22) {
            throw ValidationException::withMessages([
                'duration' => 'Jam selesai pemesanan tidak boleh melewati pukul 22.00.',
            ]);
        }

        $bookingStart = Carbon::createFromFormat(
            '!Y-m-d H:i',
            $validated['booking_date'].' '.$validated['start_time'],
            $timezone,
        );

        if ($bookingStart->lessThanOrEqualTo($nowWib)) {
            throw ValidationException::withMessages([
                'start_time' => 'Jam mulai pemesanan harus lebih dari waktu saat ini.',
            ]);
        }

        $endTimeValue = $bookingStart->copy()->addHours($duration)->format('H:i:s');
        $startTimeValue = $startTime->format('H:i:s');
        $amount = $duration * Booking::RATE_PER_HOUR;

        DB::transaction(function () use ($validated, $request, $startTimeValue, $endTimeValue, $amount) {
            $room = Room::whereKey($validated['room_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($room->status !== 'available') {
                throw ValidationException::withMessages([
                    'room_id' => 'Ruangan sedang tidak tersedia.',
                ]);
            }

            $conflict = Booking::where('room_id', $room->id)
                ->where('booking_date', $validated['booking_date'])
                ->whereIn('status', ['pending', 'approved'])
                ->where('start_time', '<', $endTimeValue)
                ->where('end_time', '>', $startTimeValue)
                ->exists();

            if ($conflict) {
                throw ValidationException::withMessages([
                    'start_time' => 'Jadwal ruangan sudah digunakan. Silakan pilih jam lain.',
                ]);
            }

            Booking::create([
                'user_id' => $request->user()->id,
                'room_id' => $room->id,
                'booking_date' => $validated['booking_date'],
                'start_time' => $startTimeValue,
                'end_time' => $endTimeValue,
                'amount' => $amount,
                'status' => 'pending',
            ]);
        });

        return redirect()
            ->route('employee.dashboard')
            ->with('success', 'Pengajuan pemesanan berhasil dikirim dan menunggu persetujuan Admin.');
    }
}
