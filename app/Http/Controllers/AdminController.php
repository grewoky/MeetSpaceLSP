<?php

namespace App\Http\Controllers;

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

        return view('admin.dashboard', compact(
            'totalEmployees',
            'pendingRegistrations',
            'approvedRegistrations'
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

        $user->registration_status = 'rejected';
        $user->save();

        return redirect()->route('admin.registrations')
            ->with('success', 'Pendaftaran karyawan berhasil ditolak.');
    }
}
