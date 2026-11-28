<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - MeetSpace</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
                MeetSpace Admin
            </a>

            <div class="d-flex align-items-center gap-3">
                <span class="text-white">
                    {{ Auth::user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container py-5">

        <div class="mb-4">
            <h3 class="fw-bold">Dashboard Admin</h3>
            <p class="text-secondary">
                Selamat datang di halaman pengelolaan MeetSpace.
            </p>
        </div>

        <!-- Ringkasan Dashboard -->
        <div class="row g-4">

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <p class="text-secondary mb-2">Total Karyawan</p>
                        <h2 class="fw-bold text-primary mb-0">
                            {{ $totalEmployees }}
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <p class="text-secondary mb-2">Menunggu Verifikasi</p>
                        <h2 class="fw-bold text-warning mb-0">
                            {{ $pendingRegistrations }}
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <p class="text-secondary mb-2">Pendaftaran Disetujui</p>
                        <h2 class="fw-bold text-success mb-0">
                            {{ $approvedRegistrations }}
                        </h2>
                    </div>
                </div>
            </div>

        </div>

        <!-- Verifikasi Pendaftaran -->
        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-2">Verifikasi Pendaftaran</h5>

                <p class="text-secondary">
                    Periksa dan kelola pendaftaran akun karyawan yang masuk.
                </p>

                <a href="{{ route('admin.registrations') }}"
                   class="btn btn-primary">
                    Kelola Pendaftaran
                </a>
            </div>
        </div>

        <!-- Manajemen Booking -->
        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-2">Manajemen Booking</h5>

                <p class="text-secondary">
                    Periksa, setujui, atau tolak pengajuan pemesanan ruang rapat dari karyawan.
                </p>

                <a href="{{ route('admin.bookings') }}"
                   class="btn btn-primary">
                    Kelola Booking
                </a>
            </div>
        </div>

        <!-- Verifikasi Pembayaran -->
        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-2">Verifikasi Pembayaran</h5>

                <p class="text-secondary">
                    Periksa bukti pembayaran yang dikirim karyawan,
                    kemudian setujui atau tolak pembayaran tersebut.
                </p>

                <a href="{{ route('admin.payments') }}"
                   class="btn btn-primary">
                    Kelola Pembayaran
                </a>
            </div>
        </div>

        <!-- Manajemen Pengumuman -->
        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-2">Manajemen Pengumuman</h5>

                <p class="text-secondary">
                    Buat, ubah, dan hapus pengumuman yang akan ditampilkan
                    kepada seluruh karyawan.
                </p>

                <a href="{{ route('admin.announcements.index') }}"
                   class="btn btn-primary">
                    Kelola Pengumuman
                </a>
            </div>
        </div>

    </main>

</body>
</html>
