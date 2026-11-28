
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Karyawan - MeetSpace</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('employee.dashboard') }}">
                MeetSpace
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

    <!-- Konten Dashboard -->
    <main class="container py-5">

    <!-- Notifikasi -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="mb-4">
        <h3 class="fw-bold">
            Halo, {{ Auth::user()->name }}!
        </h3>

            <p class="text-secondary">
                Selamat datang di MeetSpace. Kelola kebutuhan ruang rapat kamu di sini.
            </p>
        </div>

        <!-- Menu Utama -->
        <div class="row g-4">

            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <span class="fs-2">🏢</span>
                        </div>

                        <h5 class="fw-bold">Ruang Rapat</h5>

                        <p class="text-secondary small">
                            Lihat informasi dan ketersediaan ruang rapat.
                        </p>

                        <a href="{{ route ('employee.rooms')}}" class="btn btn-primary btn-sm">
                            Lihat Ruangan
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <span class="fs-2">📅</span>
                        </div>

                        <h5 class="fw-bold">Pemesanan Saya</h5>

                        <p class="text-secondary small">
                            Lihat status pemesanan ruang rapat kamu.
                        </p>

                        <a href="{{ route('employee.bookings.index') }}" class="btn btn-primary btn-sm">
                            Lihat Pemesanan
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <span class="fs-2">💳</span>
                        </div>

                        <h5 class="fw-bold">Pembayaran</h5>

                        <p class="text-secondary small">
                            Lakukan konfirmasi pembayaran pemesanan.
                        </p>

                        <a href="{{ route('employee.payments.index') }}" class="btn btn-primary btn-sm">
                            Lihat Pembayaran
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <span class="fs-2">📢</span>
                        </div>

                        <h5 class="fw-bold">Pengumuman</h5>

                        <p class="text-secondary small">
                            Baca informasi dan pengumuman terbaru.
                        </p>

                        <a href="{{ route('employee.announcements.index') }}" class="btn btn-primary btn-sm">
                            Lihat Pengumuman
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <!-- Informasi Akun -->
        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Informasi Akun</h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p class="text-secondary small mb-1">Nama Lengkap</p>
                        <p class="fw-semibold mb-0">
                            {{ Auth::user()->name }}
                        </p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <p class="text-secondary small mb-1">Email</p>
                        <p class="fw-semibold mb-0">
                            {{ Auth::user()->email }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </main>

</body>
</html>
