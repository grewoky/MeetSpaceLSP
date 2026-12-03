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

                <section class="employee-actions-section" aria-labelledby="employee-bookings-heading">
                    <div class="employee-section-heading">
                        <div>
                            <h2 id="employee-bookings-heading">Riwayat Booking</h2>
                            <p>Nominal mengikuti durasi booking dan tarif yang tersimpan.</p>
                        </div>
                        <a href="{{ route('employee.bookings.index') }}" class="btn btn-outline-primary btn-sm">
                            Lihat riwayat
                        </a>
                    </div>

                    <form method="GET" action="{{ route('employee.dashboard') }}" class="card border-0 shadow-sm mb-3">
                        <div class="card-body">
                            <div class="row g-2 align-items-end">
                                <div class="col-lg-4">
                                    <label for="dashboard-booking-search" class="form-label">Cari booking</label>
                                    <input
                                        id="dashboard-booking-search"
                                        type="search"
                                        name="search"
                                        value="{{ request('search') }}"
                                        class="form-control"
                                        placeholder="Nama ruangan atau tanggal booking"
                                    >
                                    @error('search')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-6 col-lg-2">
                                    <label for="dashboard-booking-status" class="form-label">Status</label>
                                    <select id="dashboard-booking-status" name="status" class="form-select">
                                        <option value="">Semua status</option>
                                        <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                                        <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                                        <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
                                    </select>
                                    @error('status')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-6 col-lg-2">
                                    <label for="dashboard-booking-date-from" class="form-label">Dari tanggal</label>
                                    <input id="dashboard-booking-date-from" type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
                                    @error('date_from')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-6 col-lg-2">
                                    <label for="dashboard-booking-date-to" class="form-label">Sampai tanggal</label>
                                    <input id="dashboard-booking-date-to" type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
                                    @error('date_to')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-6 col-lg-2">
                                    <label for="dashboard-booking-sort" class="form-label">Urutkan</label>
                                    <select id="dashboard-booking-sort" name="sort" class="form-select">
                                        <option value="newest" @selected(request('sort', 'newest') === 'newest')>Terbaru</option>
                                        <option value="oldest" @selected(request('sort') === 'oldest')>Terlama</option>
                                    </select>
                                    @error('sort')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="d-flex gap-2 mt-3">
                                <button type="submit" class="btn btn-primary">Terapkan</button>
                                @if (request()->hasAny(['search', 'status', 'date_from', 'date_to', 'sort']))
                                    <a href="{{ route('employee.dashboard') }}" class="btn btn-outline-secondary">Reset</a>
                                @endif
                            </div>
                        </div>
                    </form>

                    @if ($latestBookings->isEmpty())
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-secondary">
                                {{ request()->hasAny(['search', 'status', 'date_from', 'date_to']) ? 'Tidak ada booking yang sesuai dengan pencarian atau filter.' : 'Belum ada booking.' }}
                            </div>
                        </div>
                    @else
                        <div class="card border-0 shadow-sm">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Ruangan</th>
                                            <th>Tanggal</th>
                                            <th>Jam</th>
                                            <th>Total Pembayaran</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($latestBookings as $booking)
                                            <tr>
                                                <td class="fw-semibold">{{ $booking->room->name ?? 'Ruangan tidak tersedia' }}</td>
                                                <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d-m-Y') }}</td>
                                                <td>
                                                    {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}
                                                    -
                                                    {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                                                </td>
                                                <td>Rp{{ number_format((float) $booking->amountForDisplay(), 0, ',', '.') }}</td>
                                                <td>
                                                    @if ($booking->status === 'pending')
                                                        Menunggu Persetujuan
                                                    @elseif ($booking->status === 'approved')
                                                        Disetujui
                                                    @elseif ($booking->status === 'rejected')
                                                        Ditolak
                                                    @else
                                                        Status tidak diketahui
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <x-list-pagination :items="$latestBookings" label="booking" />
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
