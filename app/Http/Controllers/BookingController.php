<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    // Menampilkan formulir booking ruangan
    public function create()
    {
        $rooms = Room::where('status', 'available')
            ->orderBy('name')
            ->get();

        return view('employee.bookings.create', compact('rooms'));
    }

    
    // Menampilkan riwayat booking milik karyawan yang sedang login
        public function index(Request $request)
        {
            $bookings = Booking::with('room')
                ->where('user_id', $request->user()->id)
                ->latest()
                ->get();

            return view('employee.bookings.index', compact('bookings'));
        }
    
    // Menyimpan pengajuan booking
    public function store(Request $request): RedirectResponse
    {
        // Memvalidasi data dari formulir
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
        ], [
            'room_id.required' => 'Silakan pilih ruangan.',
            'room_id.exists' => 'Ruangan yang dipilih tidak ditemukan.',
            'booking_date.after_or_equal' => 'Tanggal booking tidak boleh di masa lalu.',
        ]);

        // Menghitung jam selesai otomatis, yaitu 2 jam setelah jam mulai
        $startTime = Carbon::createFromFormat('H:i', $validated['start_time']);
        $endTime = $startTime->copy()->addHours(2);

        // Memastikan booking selesai pada hari yang sama
        if ($endTime->toDateString() !== $startTime->toDateString()) {
            throw ValidationException::withMessages([
                'start_time' => 'Jam mulai harus memungkinkan booking selesai dalam hari yang sama.',
            ]);
        }

        $endTimeValue = $endTime->format('H:i:s');

        // Memeriksa jadwal dan menyimpan booking dalam transaksi database
        DB::transaction(function () use ($validated, $request, $startTime, $endTimeValue) {

            // Mengunci data ruangan sementara agar tidak diproses bersamaan
            $room = Room::whereKey($validated['room_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($room->status !== 'available') {
                throw ValidationException::withMessages([
                    'room_id' => 'Ruangan sedang tidak tersedia.',
                ]);
            }

            // Memeriksa apakah jadwal bertabrakan
            $conflict = Booking::where('room_id', $room->id)
                ->where('booking_date', $validated['booking_date'])
                ->whereIn('status', ['pending', 'approved'])
                ->where('start_time', '<', $endTimeValue)
                ->where('end_time', '>', $startTime->format('H:i:s'))
                ->exists();

            if ($conflict) {
                throw ValidationException::withMessages([
                    'start_time' => 'Jadwal ruangan sudah digunakan. Silakan pilih jam lain.',
                ]);
            }

            // Menyimpan booking dengan status menunggu persetujuan
            Booking::create([
                'user_id' => $request->user()->id,
                'room_id' => $room->id,
                'booking_date' => $validated['booking_date'],
                'start_time' => $startTime->format('H:i:s'),
                'end_time' => $endTimeValue,
                'status' => 'pending',
            ]);
        });

        return redirect()
            ->route('employee.dashboard')
            ->with('success', 'Pengajuan booking berhasil dikirim dan menunggu verifikasi Admin.');
    }
}
