<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#193b67">
    <title>Dasbor Karyawan | MeetSpace</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="employee-dashboard">
    <x-employee-layout>
        <main class="employee-content">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                <section class="employee-welcome-banner">
                    <div class="employee-welcome-copy">
                        <span class="employee-eyebrow">RINGKASAN RUANG KERJA</span>
                        <h1>Halo, {{ Auth::user()->name }}!</h1>
                        <p>Selamat datang di MeetSpace. Kelola kebutuhan ruang rapat kamu di sini.</p>
                    </div>
                    <span class="employee-welcome-mark" aria-hidden="true">
                        <svg><use href="#employee-icon-calendar"></use></svg>
                    </span>
                </section>

                <section class="employee-actions-section" aria-labelledby="employee-actions-heading">
                    <div class="employee-section-heading">
                        <div>
                            <h2 id="employee-actions-heading">Akses cepat</h2>
                            <p>Pilih kebutuhan ruang kerja yang ingin kamu kelola.</p>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-md-6 col-xl-3">
                            <a class="employee-action-card" href="{{ route('employee.rooms') }}">
                                <span class="employee-action-icon employee-action-icon-blue"><svg><use href="#employee-icon-door"></use></svg></span>
                                <span class="employee-action-copy">
                                    <span class="employee-action-title">Ruang Meeting</span>
                                    <span class="employee-action-description">Lihat informasi dan ketersediaan ruang rapat.</span>
                                </span>
                                <svg class="employee-action-arrow"><use href="#employee-icon-arrow"></use></svg>
                            </a>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3">
                            <a class="employee-action-card" href="{{ route('employee.bookings.index') }}">
                                <span class="employee-action-icon employee-action-icon-cyan"><svg><use href="#employee-icon-calendar"></use></svg></span>
                                <span class="employee-action-copy">
                                    <span class="employee-action-title">Pemesanan Saya</span>
                                    <span class="employee-action-description">Lihat status pemesanan ruang rapat kamu.</span>
                                </span>
                                <svg class="employee-action-arrow"><use href="#employee-icon-arrow"></use></svg>
                            </a>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3">
                            <a class="employee-action-card" href="{{ route('employee.payments.index') }}">
                                <span class="employee-action-icon employee-action-icon-green"><svg><use href="#employee-icon-card"></use></svg></span>
                                <span class="employee-action-copy">
                                    <span class="employee-action-title">Pembayaran</span>
                                    <span class="employee-action-description">Lakukan konfirmasi pembayaran pemesanan.</span>
                                </span>
                                <svg class="employee-action-arrow"><use href="#employee-icon-arrow"></use></svg>
                            </a>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3">
                            <a class="employee-action-card" href="{{ route('employee.announcements.index') }}">
                                <span class="employee-action-icon employee-action-icon-amber"><svg><use href="#employee-icon-megaphone"></use></svg></span>
                                <span class="employee-action-copy">
                                    <span class="employee-action-title">Pengumuman</span>
                                    <span class="employee-action-description">Baca informasi dan pengumuman terbaru.</span>
                                </span>
                                <svg class="employee-action-arrow"><use href="#employee-icon-arrow"></use></svg>
                            </a>
                        </div>
                    </div>
                </section>

                <section class="employee-account-card" aria-labelledby="employee-account-heading">
                    <div class="employee-account-heading">
                        <span class="employee-action-icon employee-action-icon-violet"><svg><use href="#employee-icon-user"></use></svg></span>
                        <div>
                            <h2 id="employee-account-heading">Informasi Akun</h2>
                            <p>Detail akun MeetSpace kamu.</p>
                        </div>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <span class="employee-account-label">Nama Lengkap</span>
                            <p class="employee-account-value">{{ Auth::user()->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <span class="employee-account-label">Email</span>
                            <p class="employee-account-value">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                </section>

                <footer class="employee-footer">
                    <span>MeetSpace <span aria-hidden="true">&middot;</span> Pengelolaan ruang kerja</span>
                    <span>Dasbor Karyawan</span>
                </footer>
        </main>
    </x-employee-layout>
</body>
</html>
