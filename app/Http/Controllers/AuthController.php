<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman registrasi.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Memproses registrasi karyawan.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('login')
            ->with('success', 'Pendaftaran berhasil. Silakan menunggu persetujuan Admin.');
    }

    /**
     * Menampilkan halaman login.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Menampilkan formulir pemeriksaan status pendaftaran.
     */
    public function showRegistrationStatus(): View
    {
        return view('auth.registration-status');
    }

    /**
     * Memeriksa status pendaftaran menggunakan kredensial akun.
     */
    public function checkRegistrationStatus(Request $request): View|RedirectResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (
            ! $user
            || $user->role !== 'karyawan'
            || ! Hash::check($validated['password'], $user->password)
        ) {
            return back()->withErrors([
                'email' => 'Alamat email atau kata sandi yang Anda masukkan salah.',
            ])->onlyInput('email');
        }

        return view('auth.registration-status', [
            'registrationStatus' => $user->registration_status,
        ]);
    }

    /**
     * Memproses login pengguna.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->registration_status !== 'approved') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => $user->registration_status === 'rejected'
                        ? 'Pendaftaran akun Anda ditolak. Silakan hubungi Admin untuk informasi lebih lanjut.'
                        : 'Pendaftaran akun Anda masih menunggu persetujuan Admin.',
                ])->onlyInput('email');
            }

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('employee.dashboard');
        }

        return back()->withErrors([
            'email' => 'Alamat email atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * Memproses logout pengguna.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
