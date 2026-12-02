<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    /**
     * Menampilkan dashboard Karyawan.
     */
    public function dashboard(Request $request): View
    {
        $latestBookings = Booking::with(['room', 'payment'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->limit(5)
            ->get();

        return view('employee.dashboard', compact('latestBookings'));
    }

    // Menampilkan daftar ruangan untuk karyawan
    public function rooms(): View
    {
        $rooms = Room::latest()->get();

        return view('employee.rooms', compact('rooms'));
    }
}
