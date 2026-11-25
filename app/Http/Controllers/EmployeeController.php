<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Room;

class EmployeeController extends Controller
{
    /**
     * Menampilkan dashboard Karyawan.
     */
    public function dashboard(): View
    {
        return view('employee.dashboard');
    }

    // Menampilkan daftar ruangan untuk karyawan
    public function rooms(): View
    {
        $rooms = Room::latest()->get();

        return view('employee.rooms', compact('rooms'));
    }
}
